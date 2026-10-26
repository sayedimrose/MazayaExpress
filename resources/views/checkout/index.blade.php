@extends('layouts.app')

@section('title', 'Checkout — Hyper Mazaya')
@section('meta_description', 'Complete your order at Hyper Mazaya. Select your delivery address on the map, review your items, and place your order.')

@section('head_extra')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/moyasar-payment-form@2.3.0/dist/moyasar.css" />
<style>
.leaflet-container { border: 1px solid #E8E6E1; }
.address-card.selected { border-color: #1B4332; background: #F5F5F4; }
</style>
@endsection

@section('content')
{{-- Breadcrumb --}}
<div class="bg-white border-b border-[#E8E6E1]">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center gap-2 text-xs text-[#6B7280]">
        <a href="{{ locale_url('') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.home") }}</a>
        <span>/</span>
        <a href="{{ locale_url('cart') }}" class="hover:text-[#1B4332] transition">{{ __("breadcrumb.cart") }}</a>
        <span>/</span>
        <span class="text-[#1A1A1A] font-medium">{{ __("breadcrumb.checkout") }}</span>
    </div>
</div>

<section x-data="{
    items: @js($checkoutItems),
    get subtotal() { return this.items.reduce((s, i) => s + parseFloat(i.price) * parseInt(i.qty), 0); },
    get shipping() { return this.method === 'pickup' ? 0 : (this.subtotal >= 100 ? 0 : 10); },
    get total() { return this.subtotal + this.shipping; },
    get timeSlots() {
        const isToday = this.pickupDate === this.todayString();
        return this.slotHours()
            .filter(h => !isToday || this.slotStart(h) >= this.now + 6 * 3600 * 1000)
            .map(h => this.slotLabel(h));
    },
    get pickupTodayFull() {
        return !!this.pickupDate && this.pickupDate === this.todayString() && this.timeSlots.length === 0;
    },
    get hasPickupOnly() { return this.items.some(i => !!i.pickupOnly); },
    get hasDeliverable() { return this.items.some(i => !i.pickupOnly); },
    get needsSplit() { return this.method === 'delivery' && this.hasPickupOnly && this.hasDeliverable; },
    get allCold() { return this.method === 'delivery' && this.hasPickupOnly && !this.hasDeliverable; },

    step: 1,
    method: 'delivery',
    payment: 'cod',
    placed: false,
    placing: false,
    placeError: '',
    orderRef: '',
    orderId: null,
    moyasarOpen: false,
    moyasarReady: false,
    paymentFailed: false,
    failedReason: '',

    phone: @js($userPhone) || '',
    phoneVerified: @js($userPhoneVerified) || false,
    phoneStage: 'confirm',
    phoneOtp: '',
    phoneMasked: '',
    phoneBusy: false,
    phoneError: '',
    phoneInfo: '',
    phoneCooldown: 0,
    phoneBlocked: false,
    phoneTimer: null,
    phoneModalOpen: false,

    branches: @js(pickupBranchesActive()),
    pickupBranch: 1,
    pickupDate: '',
    pickupTime: '',
    now: Date.now(),

    slotHours() {
        const hours = [];
        for (let h = 9; h <= 22; h++) hours.push(h);
        return hours;
    },
    fmtHour(h) {
        const ap = h >= 12 ? 'PM' : 'AM';
        const hr = h % 12 === 0 ? 12 : h % 12;
        return hr + ':00 ' + ap;
    },
    slotLabel(h) {
        return this.fmtHour(h) + ' \u2013 ' + this.fmtHour(h + 1);
    },
    slotStart(h) {
        const d = new Date(this.now);
        return new Date(d.getFullYear(), d.getMonth(), d.getDate(), h, 0, 0, 0).getTime();
    },
    todayString() {
        const d = new Date(this.now);
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return d.getFullYear() + '-' + m + '-' + day;
    },
    pickupStartFor(label) {
        const h = this.slotHours().find(h => this.slotLabel(h) === label);
        return h == null ? '' : String(h).padStart(2, '0') + ':00';
    },
    onPickupDateChange() {
        this.now = Date.now();
        if (!this.timeSlots.includes(this.pickupTime)) this.pickupTime = '';
    },
    refreshPickupSlots() {
        this.now = Date.now();
        if (this.pickupDate && !this.timeSlots.includes(this.pickupTime)) this.pickupTime = '';
    },

    addresses: [],
    selectedAddr: null,
    someoneElse: false,
    recipient: { name: '', phone: '' },
    landmark: '',
    addingAddr: false,
    newAddr: { label: '', lat: 24.7136, lng: 46.6753, full: '' },
    marker: null,
    map: null,

    init() {
        this.loadAddresses();
        this.phoneModalOpen = !this.phoneVerified;

        const params = new URLSearchParams(window.location.search);
        const paidRef = params.get('paid_order');
        const failedRef = params.get('failed_order');
        if (paidRef) {
            this.items = [];
            this.orderRef = paidRef;
            this.placed = true;
            document.dispatchEvent(new CustomEvent('cart:update', { detail: 0, bubbles: true }));
        } else if (failedRef) {
            this.paymentFailed = true;
            this.failedReason = params.get('reason') || '';
            this.placeError = '{{ __("checkout.payment_failed") }}';
        }

        this._slotTimer = setInterval(() => this.refreshPickupSlots(), 120000);
    },

    loadAddresses() {
        fetch('{{ route("addresses.index") }}', { headers: { 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(d => {
                if (d.success && d.addresses && d.addresses.length) {
                    this.addresses = d.addresses.map(a => ({
                        id: a.id,
                        label: a.label || 'Home',
                        full: [a.address_line1, a.city, a.state, a.country].filter(Boolean).join(', '),
                        lat: a.latitude || 24.7136,
                        lng: a.longitude || 46.6753,
                    }));
                    if (!this.selectedAddr) this.selectedAddr = this.addresses[0].id;
                }
            })
            .catch(() => {});
    },

    initMap() {
        if (this.map) return;
        this.$nextTick(() => {
            const el = this.$refs.mapEl;
            if (!el) return;
            this.map = L.map(el, { zoomControl: true }).setView([24.7136, 46.6753], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(this.map);
            this.marker = L.marker([this.newAddr.lat, this.newAddr.lng], { draggable: true }).addTo(this.map);
            this.marker.on('dragend', e => {
                const pos = e.target.getLatLng();
                this.newAddr.lat = pos.lat;
                this.newAddr.lng = pos.lng;
                this.reverseGeocode(pos.lat, pos.lng);
            });
            this.map.on('click', e => {
                this.newAddr.lat = e.latlng.lat;
                this.newAddr.lng = e.latlng.lng;
                this.marker.setLatLng(e.latlng);
                this.reverseGeocode(e.latlng.lat, e.latlng.lng);
            });
            setTimeout(() => this.map.invalidateSize(), 300);
        });
    },

    reverseGeocode(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`)
            .then(r => r.json())
            .then(d => {
                if (d && d.display_name) {
                    this.newAddr.full = d.display_name.split(',').slice(0, 4).join(',');
                }
            }).catch(() => {});
    },

    saveAddress() {
        if (!this.newAddr.label || !this.newAddr.full) return;
        this.addresses.push({
            id: Date.now(),
            label: this.newAddr.label,
            full: this.newAddr.full,
            lat: this.newAddr.lat,
            lng: this.newAddr.lng,
        });
        this.selectedAddr = this.addresses[this.addresses.length - 1].id;
        this.addingAddr = false;
        this.newAddr = { label: '', lat: 24.7136, lng: 46.6753, full: '' };
        if (this.map) { this.map.remove(); this.map = null; }
    },

    startAddAddress() {
        this.addingAddr = true;
        this.$nextTick(() => this.initMap());
    },

    cancelAddAddress() {
        this.addingAddr = false;
        this.newAddr = { label: '', lat: 24.7136, lng: 46.6753, full: '' };
        if (this.map) { this.map.remove(); this.map = null; }
    },

    canContinueShipment() {
        if (this.method === 'pickup') return this.pickupBranch && this.pickupDate && this.pickupTime;
        if (this.needsSplit) return !!this.selectedAddr && this.pickupBranch && this.pickupDate && this.pickupTime;
        if (this.allCold) return this.pickupBranch && this.pickupDate && this.pickupTime;
        return !!this.selectedAddr;
    },

    orderPayload() {
        const payload = {
            delivery_type: this.method,
            payment_method: this.payment,
        };
        if (this.method === 'delivery') {
            payload.address_id = this.selectedAddr;
            payload.landmark = this.landmark || '';
            payload.someone_else = !!this.someoneElse;
            if (this.someoneElse) {
                payload.recipient_name = this.recipient.name;
                payload.recipient_phone = this.recipient.phone;
            }
        }
        if (this.method === 'pickup' || this.needsSplit || this.allCold) {
            const b = this.branches.find(x => x.id === this.pickupBranch);
            payload.branch_name = b ? b.name : '';
            payload.pickup_date = this.pickupDate;
            payload.pickup_time = this.pickupTime;
            payload.pickup_time_start = this.pickupStartFor(this.pickupTime);
        }
        return payload;
    },

    placeOrder() {
        if (!this.canContinueShipment() || this.placing || !this.items.length) return;
        if (this.method === 'pickup' || this.needsSplit || this.allCold) {
            this.now = Date.now();
            const isToday = this.pickupDate === this.todayString();
            const start = this.pickupStartFor(this.pickupTime);
            const h = parseInt(start, 10);
            const ok = !isToday || (start !== '' && !isNaN(h) && this.slotStart(h) >= this.now + 6 * 3600 * 1000);
            if (!ok) {
                this.pickupTime = '';
                this.placeError = '{{ __("checkout.time_slot_expired") }}';
                return;
            }
        }
        if (!this.phoneVerified) {
            this.phoneStage = 'confirm';
            this.phoneError = '{{ __("checkout.phone_verification_required") }}';
            this.phoneModalOpen = true;
            this.phoneInfo = '';
            return;
        }
        this.placing = true;
        this.placeError = '';
        fetch('{{ route("orders.store") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify(this.orderPayload()),
        })
        .then(r => r.json().then(d => ({ ok: r.ok, d })))
        .then(({ ok, d }) => {
            if (ok && d.success) {
                this.orderRef = d.is_split && d.orders ? d.orders.map(o => o.order_number).join(' + ') : d.order_number;
                this.orderId = d.order_id;
                if (this.payment === 'card') {
                    this.initMoyasar(d.total);
                    return;
                }
                this.items = [];
                this.placed = true;
                document.dispatchEvent(new CustomEvent('cart:update', { detail: 0, bubbles: true }));
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                if (d.needs_verification) {
                    this.phoneVerified = false;
                    this.phoneStage = 'confirm';
                    this.phoneError = d.message || '{{ __("checkout.phone_verification_required") }}';
                    this.phoneInfo = '';
                    this.phoneModalOpen = true;
                    return;
                }
                this.placeError = d.message || '{{ __("checkout.order_place_failed") }}';
            }
        })
        .catch(() => {
            this.placeError = '{{ __("checkout.order_place_failed") }}';
        })
        .finally(() => { this.placing = false; });
    },

    initMoyasar(total) {
        this.placing = false;
        this.moyasarOpen = true;
        this.$nextTick(() => {
            if (this.moyasarReady) return;
            this.moyasarReady = true;
            try {
                Moyasar.init({
                    element: '.mysr-form',
                    amount: Math.round(parseFloat(total) * 100),
                    currency: '{{ config("services.moyasar.currency", "SAR") }}',
                    description: 'Order ' + this.orderRef,
                    publishable_api_key: '{{ config("services.moyasar.publishable_key") }}',
                    callback_url: '{{ url("payment/callback") }}',
                    methods: ['creditcard'],
                    supported_networks: ['mada', 'visa', 'mastercard', 'amex', 'unionpay'],
                    language: '{{ app()->getLocale() }}',
                    metadata: { order_id: String(this.orderId), order_number: String(this.orderRef) },
                });
            } catch (e) {
                this.moyasarOpen = false;
                this.placeError = '{{ __("checkout.payment_failed") }}';
            }
        });
    },

    retryPayment() {
        this.paymentFailed = false;
        this.failedReason = '';
        this.placeError = '';
        this.moyasarOpen = false;
        this.moyasarReady = false;
        this.step = 2;
        if (window.history && window.history.replaceState) {
            window.history.replaceState({}, '', window.location.pathname);
        }
    },

    sendPhoneOtp() {
        if (this.phoneBusy || this.phoneBlocked) return;
        this.phoneBusy = true;
        this.phoneError = '';
        this.phoneInfo = '';
        fetch('{{ route("auth.verify-phone.send") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({}),
        })
        .then(r => r.json().then(d => ({ ok: r.ok, d })))
        .then(({ ok, d }) => {
            if (ok && d.success) {
                this.phoneMasked = d.phone || this.phone;
                this.phoneStage = 'otp';
                if (d.dev_otp) this.phoneInfo = '{{ __("checkout.phone_dev_hint") }}' + ' ' + d.dev_otp;
                this.startPhoneCooldown(d.resend_after || 120);
            } else {
                this.phoneError = d.message || '{{ __("checkout.phone_verify_failed") }}';
                if (d.blocked_for) {
                    this.phoneBlocked = true;
                    this.startPhoneCooldown(d.blocked_for);
                } else if (d.resend_after) {
                    this.startPhoneCooldown(d.resend_after);
                }
            }
        })
        .catch(() => { this.phoneError = '{{ __("account.err_network") }}'; })
        .finally(() => { this.phoneBusy = false; });
    },

    startPhoneCooldown(seconds) {
        if (this.phoneTimer) clearInterval(this.phoneTimer);
        this.phoneCooldown = Math.max(1, Math.floor(seconds));
        this.phoneTimer = setInterval(() => {
            this.phoneCooldown--;
            if (this.phoneCooldown <= 0) {
                clearInterval(this.phoneTimer);
                this.phoneTimer = null;
                this.phoneBlocked = false;
            }
        }, 1000);
    },

    submitPhoneOtp() {
        if (this.phoneBusy || !this.phoneOtp) return;
        this.phoneBusy = true;
        this.phoneError = '';
        fetch('{{ route("auth.verify-phone.confirm") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ otp: this.phoneOtp }),
        })
        .then(r => r.json().then(d => ({ ok: r.ok, d })))
        .then(({ ok, d }) => {
            if (ok && d.success) {
                this.phoneVerified = true;
                this.phoneStage = 'done';
                this.phoneOtp = '';
                this.phoneInfo = '';
                setTimeout(() => { this.phoneModalOpen = false; }, 900);
            } else {
                this.phoneError = d.message || '{{ __("checkout.phone_verify_wrong_otp") }}';
            }
        })
        .catch(() => { this.phoneError = '{{ __("account.err_network") }}'; })
        .finally(() => { this.phoneBusy = false; });
    },

    editPhoneNumber() {
        window.location.href = '{{ locale_url("account?tab=profile") }}';
    },
}" class="py-8">
    <div class="max-w-7xl mx-auto px-4">

        {{-- Order Placed --}}
        <div x-show="placed" x-cloak class="text-center py-16 border border-[#E8E6E1] bg-[#F5F5F4] max-w-lg mx-auto">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-[#D4EDDA] flex items-center justify-center text-[#1B4332]">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h2 class="text-xl font-bold text-[#1A1A1A] mb-2">{{ __("checkout.order_placed") }}</h2>
            <p class="text-sm text-[#6B7280] mb-4">{{ __("checkout.order_reference") }} <span class="font-mono font-bold text-[#1A1A1A]" x-text="orderRef"></span></p>
            <div class="flex items-center justify-center gap-3">
                <a href="{{ locale_url('account?tab=orders') }}" class="inline-block px-6 py-3 bg-[#1B4332] text-white font-semibold text-sm hover:bg-[#143A2A] transition">{{ __("checkout.view_orders") }}</a>
                <a href="{{ locale_url('') }}" class="inline-block px-6 py-3 border border-[#E8E6E1] text-[#6B7280] font-semibold text-sm hover:bg-white transition">{{ __("checkout.continue_shopping") }}</a>
            </div>
        </div>

        {{-- Payment Failed --}}
        <div x-show="paymentFailed" x-cloak class="text-center py-16 border border-red-200 bg-red-50 max-w-lg mx-auto">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </div>
            <h2 class="text-xl font-bold text-[#1A1A1A] mb-2">{{ __("checkout.payment_failed_title") }}</h2>
            <p class="text-sm text-[#6B7280] mb-3" x-show="failedReason" x-cloak>{{ __("checkout.payment_failed_reason") }} <span class="font-medium text-[#1A1A1A]" x-text="failedReason"></span></p>
            <p class="text-sm text-[#6B7280] mb-4">{{ __("checkout.payment_failed_desc") }}</p>
            <div class="flex items-center justify-center gap-3">
                <button type="button" @click="retryPayment()" class="inline-block px-6 py-3 bg-[#E08520] text-white font-semibold text-sm hover:bg-[#C77018] transition">{{ __("checkout.payment_retry") }}</button>
                <a href="{{ locale_url('account?tab=orders') }}" class="inline-block px-6 py-3 border border-[#E8E6E1] text-[#6B7280] font-semibold text-sm hover:bg-white transition">{{ __("checkout.view_orders") }}</a>
            </div>
        </div>

        {{-- Empty Cart --}}
        <div x-show="!placed && !paymentFailed && items.length === 0" x-cloak class="text-center py-20 border border-[#E8E6E1] bg-[#F5F5F4] max-w-lg mx-auto">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-[#E8E6E1] flex items-center justify-center text-[#6B7280]">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
            </div>
            <h2 class="text-lg font-bold text-[#1A1A1A] mb-2">{{ __("checkout.order_empty_cart") }}</h2>
            <p class="text-sm text-[#6B7280] mb-5">{{ __("checkout.order_empty_cart_desc") }}</p>
            <a href="{{ locale_url('cart') }}" class="inline-block px-6 py-3 bg-[#1B4332] text-white font-semibold text-sm hover:bg-[#143A2A] transition">{{ __("checkout.back_to_cart") }}</a>
        </div>

        <div x-show="!placed && !paymentFailed && items.length > 0">
            <h1 class="text-lg md:text-xl font-extrabold text-[#1A1A1A] mb-6">{{ __("checkout.title") }}</h1>

            {{-- Phone Verification Modal --}}
            <div x-show="phoneModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4" @keydown.escape.window="phoneModalOpen = false">
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="phoneModalOpen = false"></div>
                <div class="relative w-full max-w-md bg-white rounded-2xl shadow-xl p-6">
                    <button @click="phoneModalOpen = false" aria-label="Close" class="absolute top-3 right-3 w-8 h-8 flex items-center justify-center rounded-full text-[#9CA3AF] hover:bg-[#F5F5F4] hover:text-[#1A1A1A] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <div class="flex items-center gap-3 mb-1">
                        <div class="w-10 h-10 rounded-full bg-[#E08520]/15 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#E08520]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <h2 class="text-lg font-bold text-[#1A1A1A]">{{ __("checkout.phone_verify_title") }}</h2>
                    </div>
                    <div x-show="phoneStage === 'confirm'">
                        <p class="text-xs text-[#6B7280] mt-2">{{ __("checkout.phone_verify_desc") }}</p>
                        <p class="text-sm font-semibold text-[#1A1A1A] mt-3" x-text="'{{ __("checkout.phone_is_correct") }}' + ' ' + (phone || '')"></p>
                        <div class="flex flex-wrap items-center gap-3 mt-4">
                            <button @click="sendPhoneOtp()" :disabled="phoneBusy || phoneBlocked" class="px-5 py-2 bg-[#1B4332] text-white text-xs font-semibold rounded-lg hover:bg-[#143A2A] transition disabled:opacity-60">
                                <span x-text="phoneBusy ? '{{ __("checkout.phone_sending") }}' : '{{ __("checkout.phone_send_otp") }}'"></span>
                            </button>
                            <button @click="editPhoneNumber()" class="text-xs font-medium text-[#E08520] hover:underline">{{ __("checkout.phone_change") }}</button>
                        </div>
                    </div>
                    <div x-show="phoneStage === 'otp'" x-cloak>
                        <p class="text-xs text-[#6B7280] mt-2" x-text="'{{ __("checkout.phone_otp_sent_to") }}' + (phoneMasked || '')"></p>
                        <div class="flex flex-wrap items-center gap-3 mt-4">
                            <input type="text" inputmode="numeric" maxlength="6" x-model="phoneOtp" placeholder="000000" class="w-36 px-3 py-2.5 text-sm border border-[#E8E6E1] bg-white rounded-lg text-center tracking-widest outline-none focus:border-[#1B4332] transition">
                            <button @click="submitPhoneOtp()" :disabled="phoneBusy || !phoneOtp" class="px-5 py-2 bg-[#1B4332] text-white text-xs font-semibold rounded-lg hover:bg-[#143A2A] transition disabled:opacity-60">
                                <span x-text="phoneBusy ? '{{ __("checkout.phone_verifying") }}' : '{{ __("checkout.phone_verify_btn") }}'"></span>
                            </button>
                            <button @click="sendPhoneOtp()" :disabled="phoneBusy || phoneCooldown > 0 || phoneBlocked" class="text-xs font-medium text-[#1B4332] hover:underline disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="phoneCooldown > 0" x-text="'{{ __("checkout.phone_resend_in") }}' + phoneCooldown + 's'"></span>
                                <span x-show="phoneCooldown <= 0">{{ __("checkout.phone_resend") }}</span>
                            </button>
                        </div>
                    </div>
                    <div x-show="phoneStage === 'done'" x-cloak class="flex items-center gap-2 text-sm font-semibold text-[#40916C] mt-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ __("checkout.phone_verified_short") }}</span>
                    </div>
                    <p x-show="phoneError" x-cloak class="text-xs text-red-600 mt-3" x-text="phoneError"></p>
                    <p x-show="phoneInfo" x-cloak class="text-xs text-[#6B7280] mt-2" x-text="phoneInfo"></p>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                {{-- Left --}}
                <div class="flex-1">
                    {{-- Steps --}}
                    <div class="flex items-center gap-0 mb-8 border border-[#E8E6E1]">
                        <div class="flex-1 py-3 text-center text-xs font-semibold uppercase tracking-wider" :class="step >= 1 ? 'bg-[#1B4332] text-white' : 'bg-[#F5F5F4] text-[#9CA3AF]'">{{ __("checkout.step_shipment") }}</div>
                        <div class="flex-1 py-3 text-center text-xs font-semibold uppercase tracking-wider border-x border-[#E8E6E1]" :class="step >= 2 ? 'bg-[#1B4332] text-white' : 'bg-[#F5F5F4] text-[#9CA3AF]'">{{ __("checkout.step_payment") }}</div>
                        <div class="flex-1 py-3 text-center text-xs font-semibold uppercase tracking-wider" :class="step >= 3 ? 'bg-[#1B4332] text-white' : 'bg-[#F5F5F4] text-[#9CA3AF]'">{{ __("checkout.step_confirm") }}</div>
                    </div>

                    {{-- Step 1: Shipment --}}
                    <div x-show="step === 1">
                        <h2 class="text-base font-bold text-[#1A1A1A] mb-4">{{ __("checkout.shipment_details") }}</h2>

                        {{-- Delivery vs Pickup --}}
                        <div class="flex items-center gap-0 mb-6 border border-[#E8E6E1]">
                            <button @click="method = 'delivery'" class="flex-1 py-3 text-center text-sm font-semibold transition" :class="method === 'delivery' ? 'bg-[#1B4332] text-white' : 'bg-white text-[#6B7280] hover:text-[#1B4332]'">
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2-1m16 1l-2-1m0 0V8a1 1 0 00-1-1h-6"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 19a2 2 0 100-4 2 2 0 000 4zm-10 0a2 2 0 100-4 2 2 0 000 4z"/></svg>
                                    {{ __("checkout.delivery") }}
                                </span>
                            </button>
                            <button @click="method = 'pickup'" class="flex-1 py-3 text-center text-sm font-semibold transition border-l border-[#E8E6E1]" :class="method === 'pickup' ? 'bg-[#1B4332] text-white' : 'bg-white text-[#6B7280] hover:text-[#1B4332]'">
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    {{ __("checkout.store_pickup") }}
                                </span>
                            </button>
                        </div>

                        {{-- Split notice (delivery + cold-chain items) --}}
                        <div x-show="needsSplit || allCold" x-cloak class="mb-5 border border-[#E08520] bg-[#E08520]/10 p-4 rounded-lg">
                            <p class="text-sm font-semibold text-[#1A1A1A]">{{ __("checkout.split_notice_title") }}</p>
                            <p class="text-xs text-[#6B7280] mt-1">{{ __("checkout.split_notice_desc") }}</p>
                        </div>

                        {{-- Delivery Content --}}
                        <div x-show="method === 'delivery'">
                            {{-- Saved Addresses --}}
                            <template x-if="addresses.length">
                                <div class="space-y-3 mb-4">
                                    <template x-for="addr in addresses" :key="addr.id">
                                        <div @click="selectedAddr = addr.id" class="address-card p-4 border cursor-pointer" :class="selectedAddr === addr.id ? 'selected' : 'border-[#E8E6E1]'">
                                            <div class="flex items-start gap-3">
                                                <input type="radio" :value="addr.id" x-model="selectedAddr" class="mt-0.5 accent-[#1B4332] shrink-0">
                                                <div>
                                                    <p class="text-sm font-semibold text-[#1A1A1A]" x-text="addr.label"></p>
                                                    <p class="text-xs text-[#6B7280] mt-0.5" x-text="addr.full"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            {{-- Add New Address --}}
                            <div x-show="!addingAddr" class="mb-5">
                                <button @click="startAddAddress()" class="flex items-center gap-2 text-sm font-medium text-[#1B4332] hover:text-[#143A2A] transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    {{ __("checkout.add_new_address") }}
                                </button>
                            </div>

                            {{-- Map + New Address Form --}}
                            <div x-show="addingAddr" x-cloak class="mb-5">
                                <div x-ref="mapEl" class="w-full h-64 mb-4"></div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="text-xs font-medium text-[#6B7280] block mb-1">{{ __("checkout.address_label") }}</label>
                                        <input type="text" x-model="newAddr.label" placeholder="{{ __("checkout.address_label_placeholder") }}" class="w-full px-3 py-2.5 text-sm border border-[#E8E6E1] bg-white focus:outline-none focus:border-[#1B4332] transition">
                                    </div>
                                    <div>
                                        <label class="text-xs font-medium text-[#6B7280] block mb-1">{{ __("checkout.detected_address") }}</label>
                                        <input type="text" x-model="newAddr.full" placeholder="{{ __("checkout.detected_address_placeholder") }}" readonly class="w-full px-3 py-2.5 text-sm border border-[#E8E6E1] bg-[#F5F5F4] text-[#6B7280]">
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <button @click="cancelAddAddress()" class="px-4 py-2.5 border border-[#E8E6E1] text-sm text-[#6B7280] hover:bg-[#F5F5F4] transition">{{ __("checkout.cancel") }}</button>
                                    <button @click="saveAddress()" class="px-6 py-2.5 bg-[#1B4332] text-white text-sm font-semibold hover:bg-[#143A2A] transition">{{ __("checkout.save_address") }}</button>
                                </div>
                            </div>

                            {{-- Landmark --}}
                            <div class="mb-5">
                                <label class="text-xs font-medium text-[#6B7280] block mb-1">{{ __("checkout.landmark") }}</label>
                                <input type="text" x-model="landmark" placeholder="{{ __("checkout.landmark_placeholder") }}" class="w-full px-3 py-2.5 text-sm border border-[#E8E6E1] bg-white focus:outline-none focus:border-[#1B4332] transition">
                            </div>

                            {{-- Receiver --}}
                            <div class="mb-5">
                                <p class="text-xs font-medium text-[#6B7280] block mb-3">{{ __("checkout.who_receives") }}</p>
                                <label class="flex items-center gap-3 p-4 border cursor-pointer mb-2" :class="!someoneElse ? 'border-[#1B4332] bg-[#1B4332]/5' : 'border-[#E8E6E1]'" @click="someoneElse = false">
                                    <input type="radio" name="receiver" :checked="!someoneElse" class="accent-[#1B4332]">
                                    <span class="text-sm text-[#1A1A1A]">{{ __("checkout.receiver_self") }}</span>
                                </label>
                                <label class="flex items-center gap-3 p-4 border cursor-pointer" :class="someoneElse ? 'border-[#1B4332] bg-[#1B4332]/5' : 'border-[#E8E6E1]'" @click="someoneElse = true">
                                    <input type="radio" name="receiver" :checked="someoneElse" class="accent-[#1B4332]">
                                    <span class="text-sm text-[#1A1A1A]">{{ __("checkout.receiver_other") }}</span>
                                </label>
                                <div x-show="someoneElse" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                                    <div>
                                        <label class="text-xs font-medium text-[#6B7280] block mb-1">{{ __("checkout.receiver_name") }}</label>
                                        <input type="text" x-model="recipient.name" placeholder="{{ __("checkout.receiver_name_placeholder") }}" class="w-full px-3 py-2.5 text-sm border border-[#E8E6E1] bg-white focus:outline-none focus:border-[#1B4332] transition">
                                    </div>
                                    <div>
                                        <label class="text-xs font-medium text-[#6B7280] block mb-1">{{ __("checkout.receiver_phone") }}</label>
                                        <input type="tel" x-model="recipient.phone" placeholder="{{ __("checkout.receiver_phone_placeholder") }}" class="w-full px-3 py-2.5 text-sm border border-[#E8E6E1] bg-white focus:outline-none focus:border-[#1B4332] transition">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Pickup Content --}}
                        <div x-show="method === 'pickup' || needsSplit || allCold" x-cloak>
                            <div x-show="needsSplit || allCold" x-cloak class="mb-4">
                                <p class="text-sm font-semibold text-[#1A1A1A]">{{ __("checkout.split_pickup_heading") }}</p>
                                <p class="text-xs text-[#6B7280] mt-0.5">{{ __("checkout.split_pickup_desc") }}</p>
                            </div>
                            <div class="space-y-3 mb-5">
                                <template x-for="b in branches" :key="b.id">
                                    <div @click="pickupBranch = b.id" class="address-card p-4 border cursor-pointer" :class="pickupBranch === b.id ? 'selected' : 'border-[#E8E6E1]'">
                                        <div class="flex items-start gap-3">
                                            <input type="radio" :value="b.id" x-model="pickupBranch" class="mt-0.5 accent-[#1B4332] shrink-0">
                                            <div>
                                                <p class="text-sm font-semibold text-[#1A1A1A]" x-text="b.name"></p>
                                                <p class="text-xs text-[#6B7280] mt-0.5" x-text="b.address"></p>
                                                <p class="text-xs text-[#9CA3AF] mt-0.5" x-text="'{{ __("checkout.hours_label") }}' + b.hours"></p>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                                <div>
                                    <label class="text-xs font-medium text-[#6B7280] block mb-1">{{ __("checkout.pickup_date") }}</label>
                                    <input type="date" x-model="pickupDate" :min="todayString()" @change="onPickupDateChange()" class="w-full px-3 py-2.5 text-sm border border-[#E8E6E1] bg-white focus:outline-none focus:border-[#1B4332] transition">
                                </div>
                                <div>
                                    <label class="text-xs font-medium text-[#6B7280] block mb-1">{{ __("checkout.pickup_time") }}</label>
                                    <select x-model="pickupTime" class="w-full px-3 py-2.5 text-sm border border-[#E8E6E1] bg-white focus:outline-none focus:border-[#1B4332] transition">
                                        <option value="">{{ __("checkout.select_time_slot") }}</option>
                                        <template x-for="slot in timeSlots" :key="slot">
                                            <option :value="slot" x-text="slot"></option>
                                        </template>
                                    </select>
                                    <p x-show="pickupTodayFull" x-cloak class="text-xs text-[#E08520] mt-2">{{ __("checkout.time_slots_today_full") }}</p>
                                </div>
                            </div>
                            <p class="text-xs text-[#6B7280] mb-3">{{ __("checkout.preparation_time_note") }}</p>
                            <p class="text-xs text-[#40916C] mb-5">{{ __("checkout.free_pickup_message") }}</p>
                        </div>

                        <button @click="if (canContinueShipment()) step = 2" class="px-8 py-3 bg-[#1B4332] text-white font-semibold text-sm hover:bg-[#143A2A] transition">{{ __("checkout.continue_payment") }}</button>
                    </div>

                    {{-- Step 2: Payment --}}
                    <div x-show="step === 2" x-cloak>
                        <h2 class="text-base font-bold text-[#1A1A1A] mb-4">{{ __("checkout.payment_method") }}</h2>
                        <div class="space-y-3">
                            <label class="flex items-center gap-3 p-4 cursor-pointer" :class="payment === 'cod' ? 'border-[#1B4332] bg-[#1B4332]/5' : 'border-[#E8E6E1]'" @click="payment = 'cod'">
                                <input type="radio" name="payment" value="cod" x-model="payment" class="accent-[#1B4332]">
                                <div>
                                    <span class="text-sm font-medium text-[#1A1A1A]">{{ __("checkout.payment_cod") }}</span>
                                    <p class="text-xs text-[#6B7280]">{{ __("checkout.payment_cod_desc") }}</p>
                                </div>
                            </label>
                            <label class="flex items-center gap-3 p-4 border cursor-pointer" :class="payment === 'card' ? 'border-[#1B4332] bg-[#1B4332]/5' : 'border-[#E8E6E1]'" @click="payment = 'card'">
                                <input type="radio" name="payment" value="card" x-model="payment" class="accent-[#1B4332]">
                                <div>
                                    <span class="text-sm font-medium text-[#1A1A1A]">{{ __("checkout.payment_card") }}</span>
                                    <p class="text-xs text-[#6B7280]">{{ __("checkout.payment_card_desc") }}</p>
                                    <p class="text-xs text-[#40916C] mt-0.5">{{ __("checkout.payment_secure") }}</p>
                                </div>
                            </label>
                        </div>
                        <div class="flex items-center gap-3 mt-6">
                            <button @click="step = 1" class="px-6 py-3 border border-[#E8E6E1] text-sm font-medium text-[#6B7280] hover:bg-[#F5F5F4] transition">&larr; {{ __("checkout.back") }}</button>
                            <button @click="step = 3" class="px-8 py-3 bg-[#1B4332] text-white font-semibold text-sm hover:bg-[#143A2A] transition">{{ __("checkout.continue_confirm") }}</button>
                        </div>
                    </div>

                    {{-- Step 3: Confirm --}}
                    <div x-show="step === 3" x-cloak>
                        <h2 class="text-base font-bold text-[#1A1A1A] mb-4">{{ __("checkout.confirm_title") }}</h2>

                        {{-- Delivery Info --}}
                        <div x-show="method === 'delivery'" class="border border-[#E8E6E1] p-4 space-y-3 mb-4">
                            <p class="text-xs font-semibold text-[#9CA3AF] uppercase tracking-wider mb-2">{{ __("checkout.delivery_details") }}</p>
                            <template x-for="addr in addresses.filter(a => a.id === selectedAddr)" :key="addr.id">
                                <div>
                                    <p class="text-sm font-semibold text-[#1A1A1A]" x-text="addr.label"></p>
                                    <p class="text-sm text-[#6B7280]" x-text="addr.full"></p>
                                </div>
                            </template>
                            <p class="text-sm text-[#6B7280]" x-show="landmark" x-text="'{{ __("checkout.landmark_label") }}' + landmark"></p>
                            <p class="text-sm text-[#1A1A1A]" x-show="!someoneElse">Receiver: {{ __("checkout.receiver_self") }}</p>
                            <div x-show="someoneElse">
                                <p class="text-sm text-[#1A1A1A]" x-text="'{{ __("checkout.receiver_label") }}' + recipient.name"></p>
                                <p class="text-sm text-[#6B7280]" x-text="recipient.phone"></p>
                            </div>
                        </div>

                        {{-- Pickup Info --}}
                        <div x-show="method === 'pickup' || needsSplit || allCold" x-cloak class="border border-[#E8E6E1] p-4 space-y-3 mb-4">
                            <p class="text-xs font-semibold text-[#9CA3AF] uppercase tracking-wider mb-2">{{ __("checkout.pickup_details") }}</p>
                            <template x-for="b in branches.filter(b => b.id === pickupBranch)" :key="b.id">
                                <div>
                                    <p class="text-sm font-semibold text-[#1A1A1A]" x-text="b.name + '{{ __("checkout.branch_suffix") }}'"></p>
                                    <p class="text-sm text-[#6B7280]" x-text="b.address"></p>
                                    <p class="text-sm text-[#6B7280] mt-1" x-show="pickupDate" x-text="'{{ __("checkout.date_label") }}' + pickupDate"></p>
                                    <p class="text-sm text-[#6B7280]" x-show="pickupTime" x-text="'{{ __("checkout.time_label") }}' + pickupTime"></p>
                                </div>
                            </template>
                        </div>

                        <div class="border border-[#E8E6E1] p-4 space-y-3 mb-4">
                            <p class="text-xs font-semibold text-[#9CA3AF] uppercase tracking-wider mb-2">{{ __("checkout.payment_method") }}</p>
                            <p class="text-sm text-[#1A1A1A]" x-text="payment === 'card' ? '{{ __("checkout.payment_card") }}' : '{{ __("checkout.payment_cod") }}'"></p>
                        </div>

                        <div class="border border-[#E8E6E1] p-4 space-y-2 mb-4">
                            <p class="text-xs font-semibold text-[#9CA3AF] uppercase tracking-wider mb-2">{{ __("checkout.estimated_timeline") }}</p>
                            <div class="flex items-center gap-3 text-sm">
                                <span class="w-2 h-2 bg-[#40916C] shrink-0"></span>
                                <span class="text-[#6B7280]">{{ __("checkout.status_confirmed") }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <span class="w-2 h-2 bg-[#E8E6E1] shrink-0"></span>
                                <span class="text-[#6B7280]">{{ __("checkout.status_preparing") }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <span class="w-2 h-2 bg-[#E8E6E1] shrink-0"></span>
                                <span class="text-[#6B7280]" x-text="method === 'pickup' ? '{{ __("checkout.status_ready_pickup") }}' : '{{ __("checkout.status_out_for_delivery") }}'"></span>
                            </div>
                            <div class="flex items-center gap-3 text-sm">
                                <span class="w-2 h-2 bg-[#E8E6E1] shrink-0"></span>
                                <span class="text-[#6B7280]" x-text="method === 'pickup' ? '{{ __("checkout.status_picked_up") }}' : '{{ __("checkout.status_delivered") }}'"></span>
                            </div>
                        </div>

                        <div x-show="placeError" x-cloak class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 text-sm" x-text="placeError"></div>

                        {{-- Card payment (Moyasar form) --}}
                        <div x-show="moyasarOpen" x-cloak class="border border-[#E8E6E1] p-4 mb-4">
                            <p class="text-sm font-semibold text-[#1A1A1A] mb-3">{{ __("checkout.payment_processing") }}</p>
                            <div class="mysr-form"></div>
                        </div>

                        <div x-show="!moyasarOpen" class="flex items-center gap-3 mt-6">
                            <button @click="step = 2" class="px-6 py-3 border border-[#E8E6E1] text-sm font-medium text-[#6B7280] hover:bg-[#F5F5F4] transition">&larr; {{ __("checkout.back") }}</button>
                            <button @click="placeOrder()" :disabled="placing" class="px-8 py-3 bg-[#E08520] text-white font-semibold text-sm hover:bg-[#C77018] transition flex items-center gap-2 disabled:opacity-60">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span x-text="placing ? '{{ __("checkout.placing_order") }}' : '{{ __("checkout.place_order") }}'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Right: Order Summary --}}
                <div class="w-full lg:w-80 shrink-0">
                    <div class="bg-[#F5F5F4] border border-[#E8E6E1] p-6">
                        <h3 class="text-sm font-bold text-[#1A1A1A] uppercase tracking-wider mb-4">{{ __("checkout.order_summary") }}</h3>
                        <div class="space-y-3 mb-4">
                            <template x-for="(item, i) in items" :key="item.item_no + item.uom + item.barcode">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg product-image-bg flex items-center justify-center overflow-hidden shrink-0">
                                        <template x-if="item.image">
                                            <img :src="item.image" :alt="item.name" class="w-full h-full object-contain">
                                        </template>
                                        <template x-if="!item.image">
                                            <span class="text-[#40916C]" x-html="item.iconSvg"></span>
                                        </template>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <p class="text-xs text-[#6B7280] truncate" x-text="item.name"></p>
                                            <span x-show="item.pickupOnly" class="shrink-0 text-[10px] font-semibold text-[#E08520] bg-[#E08520]/15 px-1.5 py-0.5 rounded">{{ __("checkout.badge_pickup") }}</span>
                                        </div>
                                        <p class="text-xs text-[#9CA3AF]" x-text="'{{ __("checkout.qty_label") }}' + item.qty"></p>
                                    </div>
                                    <span class="text-sm font-medium text-[#1A1A1A] shrink-0" x-text="(item.price * item.qty).toFixed(2) + ' ' + window.CURRENCY"></span>
                                </div>
                            </template>
                        </div>
                        <div class="space-y-3 text-sm pt-4 border-t border-[#E8E6E1]">
                            <div class="flex justify-between">
                                <span class="text-[#6B7280]">{{ __("cart.subtotal") }}</span>
                                <span class="text-[#1A1A1A] font-medium" x-text="subtotal.toFixed(2) + ' ' + window.CURRENCY"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#6B7280]">{{ __("cart.shipping") }}</span>
                                <span class="font-medium" :class="shipping === 0 ? 'text-[#40916C]' : 'text-[#1A1A1A]'" x-text="shipping === 0 ? '{{ __("cart.free_shipping") }}' : shipping.toFixed(2) + ' ' + window.CURRENCY"></span>
                            </div>
                            <div class="pt-3 border-t border-[#E8E6E1] flex justify-between">
                                <span class="font-bold text-[#1A1A1A]">{{ __("cart.total") }}</span>
                                <span class="font-bold text-[#1A1A1A] text-lg" x-text="total.toFixed(2) + ' ' + window.CURRENCY"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moyasar-payment-form@2.3.0/dist/moyasar.umd.js"></script>
@endsection
