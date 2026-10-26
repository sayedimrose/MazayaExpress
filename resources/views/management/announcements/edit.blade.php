@extends('management.layouts.app')

@section('title', 'Edit Announcement')
@section('page_title', 'Edit Announcement')

@section('content')
    <div class="mx-auto w-full max-w-4xl">
        <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Announcement</h1>
                <p class="mt-1 text-sm text-gray-500">Update this launch popup.</p>
            </div>
            <a href="{{ route('management.announcements') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition hover:text-gray-700">Back to announcements</a>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="mb-1 font-semibold">Please fix the following errors:</p>
                <ul class="list-inside list-disc space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('management.announcements.update', $announcement->id) }}" enctype="multipart/form-data" class="space-y-6" x-data="{ type: '{{ old('type', $announcement->type) }}' }">
            @csrf
            @method('PUT')

            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-base font-semibold text-gray-800">Content</h2>
                    <p class="mt-0.5 text-sm text-gray-500">English and Arabic are optional per field; the app picks the one matching its language.</p>
                </div>

                <div class="grid gap-5 p-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="type" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Type *</label>
                        <select id="type" name="type" x-model="type" required
                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected(old('type', $announcement->type) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-400">"Ad" = a full portrait image with a close button. "Post" = a card with title, body, image and a button.</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="title_en" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Title (English) *</label>
                        <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $announcement->title_en) }}" required
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        @error('title_en') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2" x-show="type === 'post'" x-cloak>
                        <label for="title_ar" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Title (Arabic)</label>
                        <input type="text" id="title_ar" name="title_ar" value="{{ old('title_ar', $announcement->title_ar) }}" dir="rtl"
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                    </div>

                    <div class="sm:col-span-2" x-show="type === 'post'" x-cloak>
                        <label for="body_en" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Body / Description (English)</label>
                        <textarea id="body_en" name="body_en" rows="3"
                                  class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">{{ old('body_en', $announcement->body_en) }}</textarea>
                    </div>

                    <div class="sm:col-span-2" x-show="type === 'post'" x-cloak>
                        <label for="body_ar" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Body / Description (Arabic)</label>
                        <textarea id="body_ar" name="body_ar" rows="3" dir="rtl"
                                  class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">{{ old('body_ar', $announcement->body_ar) }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="image" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Image <span x-show="type === 'ad'" class="text-red-500">*</span></label>
                        @if($announcement->image)
                            <div class="mb-2 flex items-center gap-3">
                                <img src="{{ url('announcements/' . $announcement->image) }}" class="h-16 w-16 rounded-lg object-cover ring-1 ring-gray-200" alt="">
                                <span class="text-xs text-gray-400">Current image</span>
                            </div>
                        @endif
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                        <p class="mt-1 text-xs text-gray-400"><span x-show="type === 'ad'">Portrait image recommended. </span>Leave empty to keep the current image. JPEG / PNG / WebP, max 5 MB.</p>
                        @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h2 class="text-base font-semibold text-gray-800">Action button &amp; display</h2>
                </div>

                <div class="grid gap-5 p-6 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="action_url" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Action URL (optional)</label>
                        <input type="text" id="action_url" name="action_url" value="{{ old('action_url', $announcement->action_url) }}"
                               placeholder="https://… or /offers or /product/ITEM-CODE"
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        <p class="mt-1 text-xs text-gray-400">Where the popup's button takes the user (a web link or an in-app screen).</p>
                    </div>

                    <div x-show="type === 'post'" x-cloak>
                        <label for="action_label_en" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Button label (English)</label>
                        <input type="text" id="action_label_en" name="action_label_en" value="{{ old('action_label_en', $announcement->action_label_en) }}"
                               placeholder="Shop Now"
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    </div>

                    <div x-show="type === 'post'" x-cloak>
                        <label for="action_label_ar" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Button label (Arabic)</label>
                        <input type="text" id="action_label_ar" name="action_label_ar" value="{{ old('action_label_ar', $announcement->action_label_ar) }}" dir="rtl"
                               placeholder="تسوق الآن"
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    </div>

                    <div>
                        <label for="display_mode" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Display frequency *</label>
                        <select id="display_mode" name="display_mode" required
                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                            @foreach ($displayModes as $value => $label)
                                <option value="{{ $value }}" @selected(old('display_mode', $announcement->display_mode) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-400">"Show once" hides the popup after the user dismisses it; "Show every time" always reopens.</p>
                    </div>

                    <div>
                        <label for="status" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Status *</label>
                        <select id="status" name="status" required
                                class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                            <option value="active" @selected(old('status', $announcement->status) === 'active')>Active</option>
                            <option value="inactive" @selected(old('status', $announcement->status) === 'inactive')>Inactive</option>
                        </select>
                    </div>

                    <div>
                        <label for="starts_at" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Starts at (optional)</label>
                        <input type="datetime-local" id="starts_at" name="starts_at"
                               value="{{ old('starts_at', $announcement->starts_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    </div>

                    <div>
                        <label for="ends_at" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Ends at (optional)</label>
                        <input type="datetime-local" id="ends_at" name="ends_at"
                               value="{{ old('ends_at', $announcement->ends_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    </div>

                    <div>
                        <label for="sort_order" class="mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-gray-500">Sort order</label>
                        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $announcement->sort_order) }}" min="0"
                               class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none transition focus:border-brand-500">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('management.announcements') }}" class="rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100">Cancel</a>
                <button type="submit" class="rounded-lg bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-brand-800">Save Changes</button>
            </div>
        </form>
    </div>
@endsection

