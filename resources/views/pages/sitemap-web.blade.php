<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sitemap — Hyper Mazaya (Dev)</title>
<meta name="robots" content="noindex, nofollow">
<script src="https://cdn.tailwindcss.com"></script>
<style>
    ul.tree { list-style: none; margin: 0; padding-left: 24px; position: relative; }
    ul.tree > li { position: relative; padding: 6px 0 6px 16px; }
    ul.tree > li::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 1px; background: #cbd5d1; }
    ul.tree > li::after { content: ''; position: absolute; left: 0; top: 1.05em; width: 12px; height: 1px; background: #cbd5d1; }
    ul.tree > li:last-child::before { bottom: auto; height: 1.1em; }
    .node { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 8px; font-size: 13px; border: 1px solid; }
    .root .node { font-size: 15px; font-weight: 800; }
    .branch .node { font-weight: 700; }
    .page .node { font-weight: 500; }
    .dot { width: 7px; height: 7px; border-radius: 99px; background: currentColor; flex-shrink: 0; }
</style>
</head>
<body class="bg-[#F4F5F7] min-h-screen">

<div class="max-w-4xl mx-auto px-6 py-10">

    <header class="mb-8">
        <div class="flex items-center gap-3">
            <h1 class="text-xl font-bold text-[#1B4332]">Sitemap — Hyper Mazaya</h1>
            <span class="px-2.5 py-0.5 rounded-full bg-[#E08520] text-white text-[10px] font-bold uppercase tracking-wide">Dev only</span>
        </div>
        <p class="text-sm text-[#6B7280] mt-1">Website hierarchy for development &amp; stakeholder planning. Not linked from the public site.</p>
    </header>

    <div class="bg-white border border-[#E8E6E1] rounded-xl p-6 sm:p-8 overflow-x-auto">
        <ul class="tree">
            <li class="root">
                <span class="node border-[#1B4332] bg-[#1B4332] text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    Hyper Mazaya
                </span>

                <ul class="tree">
                    <li class="branch">
                        <span class="node border-[#B45309] bg-[#FFF7ED] text-[#B45309]"><span class="dot"></span>Storefront <span class="text-[11px] font-normal opacity-70">/en · /ar</span></span>
                        <ul class="tree">
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Home <span class="text-[11px] font-normal text-[#9CA3AF]">/</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Product Detail <span class="text-[11px] font-normal text-[#9CA3AF]">/product/{itemNo}</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Category <span class="text-[11px] font-normal text-[#9CA3AF]">/category/{slug}</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Listing / Search <span class="text-[11px] font-normal text-[#9CA3AF]">/listing</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Cart <span class="text-[11px] font-normal text-[#9CA3AF]">/cart</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Wishlist <span class="text-[11px] font-normal text-[#9CA3AF]">/wishlist</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Checkout <span class="text-[11px] font-normal text-[#9CA3AF]">/checkout</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Account <span class="text-[11px] font-normal text-[#9CA3AF]">/account</span></span></li>
                        </ul>
                    </li>

                    <li class="branch">
                        <span class="node border-[#1B4332] bg-[#EEF7F1] text-[#1B4332]"><span class="dot"></span>Information</span>
                        <ul class="tree">
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Help Center <span class="text-[11px] font-normal text-[#9CA3AF]">/help-center</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Returns <span class="text-[11px] font-normal text-[#9CA3AF]">/returns</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Delivery Info <span class="text-[11px] font-normal text-[#9CA3AF]">/delivery-info</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Terms <span class="text-[11px] font-normal text-[#9CA3AF]">/terms</span></span></li>
                        </ul>
                    </li>

                    <li class="branch">
                        <span class="node border-[#B45309] bg-[#FFF7ED] text-[#B45309]"><span class="dot"></span>Authentication</span>
                        <ul class="tree">
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Login <span class="text-[11px] font-normal text-[#9CA3AF]">/login</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Register <span class="text-[11px] font-normal text-[#9CA3AF]">/register</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Forgot Password <span class="text-[11px] font-normal text-[#9CA3AF]">/forgot-password</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Reset Password <span class="text-[11px] font-normal text-[#9CA3AF]">/reset-password</span></span></li>
                        </ul>
                    </li>

                    <li class="branch">
                        <span class="node border-[#E08520] bg-[#FFF7ED] text-[#B45309]"><span class="dot"></span>Cart &amp; Wishlist API</span>
                        <ul class="tree">
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Cart <span class="text-[11px] font-normal text-[#9CA3AF]">/cart/add · update · remove · clear · data</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Wishlist <span class="text-[11px] font-normal text-[#9CA3AF]">/wishlist/add · remove · toggle · data</span></span></li>
                        </ul>
                    </li>

                    <li class="branch">
                        <span class="node border-[#4338CA] bg-[#EEF0FE] text-[#4338CA]"><span class="dot"></span>Orders</span>
                        <ul class="tree">
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>History <span class="text-[11px] font-normal text-[#9CA3AF]">/orders</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Place Order <span class="text-[11px] font-normal text-[#9CA3AF]">/orders</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Reorder <span class="text-[11px] font-normal text-[#9CA3AF]">/orders/{id}/reorder</span></span></li>
                        </ul>
                    </li>

                    <li class="branch">
                        <span class="node border-[#0F766E] bg-[#ECFDF5] text-[#0F766E]"><span class="dot"></span>Account APIs</span>
                        <ul class="tree">
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Profile <span class="text-[11px] font-normal text-[#9CA3AF]">update · delete · password</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Security <span class="text-[11px] font-normal text-[#9CA3AF]">2FA · email verify · sessions</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Addresses <span class="text-[11px] font-normal text-[#9CA3AF]">CRUD</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Payment Methods <span class="text-[11px] font-normal text-[#9CA3AF]">CRUD</span></span></li>
                        </ul>
                    </li>

                    <li class="branch">
                        <span class="node border-[#6D28D9] bg-[#F6EFFF] text-[#6D28D9]"><span class="dot"></span>Development</span>
                        <ul class="tree">
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Sitemap (this page) <span class="text-[11px] font-normal text-[#9CA3AF]">/sitemap-web</span></span></li>
                        </ul>
                    </li>

                    <li class="branch">
                        <span class="node border-[#0F766E] bg-[#ECFDF5] text-[#0F766E]"><span class="dot"></span>JSON API</span>
                        <ul class="tree">
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>App Info <span class="text-[11px] font-normal text-[#9CA3AF]">/api/</span></span></li>
                            <li class="page"><span class="node border-[#E8E6E1] bg-[#FAFAF9] text-[#1A1A1A]"><span class="dot"></span>Health Check <span class="text-[11px] font-normal text-[#9CA3AF]">/api/health</span></span></li>
                        </ul>
                    </li>
                </ul>
            </li>
        </ul>
    </div>

    <p class="text-center text-[11px] text-[#9CA3AF] mt-6">Internal tool — not linked from the public storefront.</p>
</div>
</body>
</html>
