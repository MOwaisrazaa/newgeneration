<style>
@media (max-width: 768px) {
    .bwt-alert-section {
        padding-top: 10px !important;
        padding-bottom: 6px !important;
    }
    .bwt-alert-box {
        padding: 10px 14px !important;
        font-size: 0.88rem !important;
        line-height: 1.4 !important;
        gap: 8px !important;
        border-radius: 10px !important;
    }
    .bwt-alert-box i, .bwt-alert-box svg {
        width: 18px !important;
        height: 18px !important;
    }
}
</style>

@if (session('error'))
    <div class="section-container bwt-alert-section" style="padding-top: 20px; padding-bottom: 10px;">
        <div class="bwt-alert-box" style="background-color: #FDF2F2; border: 1px solid #FBD5D5; color: #9B1C1C; padding: 14px 18px; border-radius: 8px; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; gap: 10px; font-size: 0.95rem;">
            <i data-lucide="alert-circle" style="width: 20px; height: 20px; flex-shrink: 0; color: #E02424;"></i>
            <span>{{ session('error') }}</span>
        </div>
    </div>
@endif

@if (session('success'))
    <div class="section-container bwt-alert-section" style="padding-top: 20px; padding-bottom: 10px;">
        <div class="bwt-alert-box" style="background-color: #EDFDFD; border: 1px solid #C2F3F3; color: #036B6B; padding: 14px 18px; border-radius: 8px; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; align-items: center; gap: 10px; font-size: 0.95rem;">
            <i data-lucide="check-circle" style="width: 20px; height: 20px; flex-shrink: 0; color: #0D9488;"></i>
            <span>{{ session('success') }}</span>
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="section-container" style="padding-top: 20px; padding-bottom: 10px;">
        <div style="background-color: #FDF2F2; border: 1px solid #FBD5D5; color: #9B1C1C; padding: 14px 18px; border-radius: 8px; font-family: 'Plus Jakarta Sans', sans-serif; display: flex; flex-direction: column; gap: 6px; font-size: 0.95rem;">
            <div style="display: flex; align-items: center; gap: 10px; font-weight: 600;">
                <i data-lucide="alert-circle" style="width: 20px; height: 20px; flex-shrink: 0; color: #E02424;"></i>
                <span>Please fix the following issues:</span>
            </div>
            <ul style="margin: 0 0 0 30px; padding: 0; list-style-type: disc; line-height: 1.5;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
