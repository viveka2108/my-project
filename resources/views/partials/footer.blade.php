@php
    $globalSetting = \App\Models\Setting::where('status', 'Active')->first();
    $brandLogo = $globalSetting && $globalSetting->logo_image ? asset($globalSetting->logo_image) : asset('images/image.png');
@endphp

<style>
    .app-footer-wrapper {
        background-color: #f6fbf8;
        padding: 20px 30px;
        display: flex;
        align-items: center;
        margin-top: auto;
        font-family: inherit;
        position: relative;
        overflow: hidden;
    }

    .app-footer-wrapper::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 350px;
        background-image: radial-gradient(#97c7a9 1.5px, transparent 1.5px);
        background-size: 16px 16px;
        background-position: 0 0, 8px 8px;
        opacity: 0.35;
        pointer-events: none;
        mask-image: linear-gradient(to right, transparent 0%, black 70%);
        -webkit-mask-image: linear-gradient(to right, transparent 0%, black 70%);
    }

    .footer-logo {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        padding-right: 6px;
        z-index: 1;
    }

    .footer-logo img {
        width: 32px;
        height: 32px;
        object-fit: contain;
    }

    .footer-logo-text {
        font-size: 9px;
        font-weight: 800;
        color: #064e3b;
        line-height: 1.1;
        text-align: center;
        letter-spacing: 0.05em;
    }

    .footer-divider {
        width: 1px;
        height: 40px;
        background-color: #d1e3d7;
        margin: 0 30px;
        z-index: 1;
    }

    .footer-copyright {
        font-size: 11px;
        font-weight: 500;
        color: #475569;
        line-height: 1.6;
        z-index: 1;
    }

    .footer-desc-wrapper {
        display: flex;
        align-items: center;
        gap: 16px;
        z-index: 1;
    }

    .footer-icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e6f4ea;
        color: #15803d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .footer-desc-text {
        font-size: 11px;
        font-weight: 500;
        color: #475569;
        line-height: 1.6;
    }

    @media (max-width: 820px) {
        .app-footer-wrapper {
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .footer-divider {
            display: none;
        }
        .footer-copyright {
            text-align: center;
            width: 100%;
            order: 3;
        }
        .footer-desc-wrapper {
            order: 2;
        }
    }

    @media (max-width: 580px) {
        .app-footer-wrapper {
            flex-direction: column;
            text-align: center;
            padding: 24px 16px;
        }
        .footer-desc-wrapper {
            flex-direction: column;
        }
    }
</style>

<footer class="app-footer-wrapper">
    <div class="footer-logo">
        <img src="{{ $brandLogo }}" alt="Austro Carbon Logo">
        <div class="footer-logo-text">AUSTRO<br>CARBON</div>
    </div>

    <div class="footer-divider"></div>

    <div class="footer-copyright">
        &copy; 2025 Austro Carbon Private Limited.<br>
        All rights reserved.
    </div>

    <div class="footer-divider"></div>

    <div class="footer-desc-wrapper">
        <div class="footer-icon-circle">
            <i class="fa-regular fa-file-lines"></i>
        </div>
        <div class="footer-desc-text">
            ERP flow based on GRN, kiln, QC, destone,<br>granulation, inventory and dispatch documentation.
        </div>
    </div>
</footer>