@php
    $themeFonts = \App\Services\ThemeService::availableFonts();
    $themePresets = \App\Services\ThemeService::presets();
    $themeCurrent = \App\Services\ThemeService::current();
@endphp

<!-- GYM-INLINE-APPEARANCE-START -->


            
            </div>
        </div>

        

        
    </form>
</div>

<script>
    function gymHexToRgb(hex) {
        hex = (hex || '').replace('#', '').trim();
        if (hex.length !== 6) return '22, 163, 74';
        return `${parseInt(hex.slice(0,2),16)}, ${parseInt(hex.slice(2,4),16)}, ${parseInt(hex.slice(4,6),16)}`;
    }
    function gymApplyPreset(p, s, a, bg) {
        const pp = document.getElementById('gymPrimaryPicker');
        const sp = document.getElementById('gymSecondaryPicker');
        const ap = document.getElementById('gymAccentPicker');
        const bs = document.getElementById('gymBgSelect');
        if (pp) pp.value = p;
        if (sp) sp.value = s;
        if (ap) ap.value = a;
        if (bs) bs.value = bg;
        gymSyncPreview();
    }
    function gymSyncHex(part) {
        const hexEl = document.getElementById('gym' + part + 'Hex');
        const pickEl = document.getElementById('gym' + part + 'Picker');
        if (hexEl && pickEl && /^#[0-9a-fA-F]{6}$/.test(hexEl.value.trim())) {
            pickEl.value = hexEl.value.trim().toLowerCase();
            gymSyncPreview();
        }
    }
    function gymSyncPreview() {
        const pp = document.getElementById('gymPrimaryPicker');
        const sp = document.getElementById('gymSecondaryPicker');
        const ap = document.getElementById('gymAccentPicker');
        const ph = document.getElementById('gymPrimaryHex');
        const sh = document.getElementById('gymSecondaryHex');
        const ah = document.getElementById('gymAccentHex');
        const fs = document.getElementById('gymFontSelect');
        const bs = document.getElementById('gymBgSelect');
        if (!pp || !sp || !ap) return;

        const p = pp.value.toLowerCase(), s = sp.value.toLowerCase(), a = ap.value.toLowerCase();
        if (ph) ph.value = p;
        if (sh) sh.value = s;
        if (ah) ah.value = a;

        const pRgb = gymHexToRgb(p), sRgb = gymHexToRgb(s), aRgb = gymHexToRgb(a);
        document.documentElement.style.setProperty('--theme-primary', p);
        document.documentElement.style.setProperty('--theme-secondary', s);
        document.documentElement.style.setProperty('--theme-accent', a);

        const isDark = document.documentElement.classList.contains('dark') || document.body.classList.contains('dark') || getComputedStyle(document.body).backgroundColor === 'rgb(9, 13, 22)';
        const bgStyle = bs ? bs.value : 'mesh';
        let bgCss = isDark
            ? `radial-gradient(at 0% 0%, rgba(${pRgb}, 0.25) 0px, transparent 55%), radial-gradient(at 100% 0%, rgba(${sRgb}, 0.20) 0px, transparent 55%), radial-gradient(at 50% 100%, rgba(${aRgb}, 0.13) 0px, transparent 55%), #090d16`
            : `radial-gradient(at 0% 0%, rgba(${pRgb}, 0.14) 0px, transparent 52%), radial-gradient(at 100% 0%, rgba(${sRgb}, 0.14) 0px, transparent 52%), radial-gradient(at 100% 100%, rgba(${aRgb}, 0.10) 0px, transparent 50%), #f8fafc`;

        if (bgStyle === 'gradient') {
            bgCss = isDark
                ? `linear-gradient(135deg, rgba(${pRgb}, 0.22) 0%, #090d16 50%, rgba(${sRgb}, 0.18) 100%)`
                : `linear-gradient(135deg, rgba(${pRgb}, 0.11) 0%, #f8fafc 48%, rgba(${sRgb}, 0.12) 100%)`;
        } else if (bgStyle === 'soft') {
            bgCss = isDark ? '#0b1120' : `color-mix(in srgb, ${p} 6%, #f8fafc)`;
        } else if (bgStyle === 'solid') {
            bgCss = isDark ? '#090d16' : '#f8fafc';
        }
        document.body.style.setProperty('background', bgCss, 'important');

        if (fs && fs.selectedIndex >= 0) {
            const opt = fs.options[fs.selectedIndex];
            let link = document.getElementById('gym-live-font-css');
            if (!link) {
                link = document.createElement('link');
                link.id = 'gym-live-font-css';
                link.rel = 'stylesheet';
                document.head.appendChild(link);
            }
            if (opt.dataset.url && link.href !== opt.dataset.url) {
                link.href = opt.dataset.url;
            }
            if (opt.dataset.family) {
                document.body.style.setProperty('font-family', opt.dataset.family, 'important');
            }
        }
    }
</script>
<!-- GYM-INLINE-APPEARANCE-END -->
