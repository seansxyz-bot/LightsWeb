class HtmlColorWheelPicker {
    constructor(opts) {
        this.wheel = document.getElementById(opts.wheelId);
        this.bar = document.getElementById(opts.barId);
        this.rInput = document.getElementById(opts.rInputId);
        this.gInput = document.getElementById(opts.gInputId);
        this.bInput = document.getElementById(opts.bInputId);
        this.preview = document.getElementById(opts.previewId);

        this.h = 0;
        this.s = 1;
        this.v = 1;

        this.dragWheel = false;
        this.dragBar = false;

        this.init();
    }

    init() {
        const r = parseInt(this.rInput.value || '255', 10);
        const g = parseInt(this.gInput.value || '255', 10);
        const b = parseInt(this.bInput.value || '255', 10);

        this.setRGB(r, g, b);

        this.wheel.addEventListener('mousedown', e => {
            this.dragWheel = true;
            this.pickWheel(e);
        });

        this.bar.addEventListener('mousedown', e => {
            this.dragBar = true;
            this.pickBar(e);
        });

        window.addEventListener('mousemove', e => {
            if (this.dragWheel) this.pickWheel(e);
            if (this.dragBar) this.pickBar(e);
        });

        window.addEventListener('mouseup', () => {
            this.dragWheel = false;
            this.dragBar = false;
        });

        this.wheel.addEventListener('touchstart', e => {
            e.preventDefault();
            this.dragWheel = true;
            this.pickWheel(e.touches[0]);
        }, { passive: false });

        this.bar.addEventListener('touchstart', e => {
            e.preventDefault();
            this.dragBar = true;
            this.pickBar(e.touches[0]);
        }, { passive: false });

        window.addEventListener('touchmove', e => {
            if (this.dragWheel) this.pickWheel(e.touches[0]);
            if (this.dragBar) this.pickBar(e.touches[0]);
        }, { passive: false });

        window.addEventListener('touchend', () => {
            this.dragWheel = false;
            this.dragBar = false;
        });

        [this.rInput, this.gInput, this.bInput].forEach(input => {
            input.addEventListener('input', () => {
                const r = this.clamp(parseInt(this.rInput.value || '0', 10), 0, 255);
                const g = this.clamp(parseInt(this.gInput.value || '0', 10), 0, 255);
                const b = this.clamp(parseInt(this.bInput.value || '0', 10), 0, 255);
                this.setRGB(r, g, b);
            });
        });
    }

    clamp(v, lo, hi) {
        return Math.max(lo, Math.min(hi, isNaN(v) ? lo : v));
    }

    hsvToRgb(h, s, v) {
        const c = v * s;
        const x = c * (1 - Math.abs((h / 60) % 2 - 1));
        const m = v - c;
        let rp = 0, gp = 0, bp = 0;

        if (h < 60) [rp, gp, bp] = [c, x, 0];
        else if (h < 120) [rp, gp, bp] = [x, c, 0];
        else if (h < 180) [rp, gp, bp] = [0, c, x];
        else if (h < 240) [rp, gp, bp] = [0, x, c];
        else if (h < 300) [rp, gp, bp] = [x, 0, c];
        else [rp, gp, bp] = [c, 0, x];

        return {
            r: Math.round((rp + m) * 255),
            g: Math.round((gp + m) * 255),
            b: Math.round((bp + m) * 255)
        };
    }

    rgbToHsv(r, g, b) {
        const rf = r / 255, gf = g / 255, bf = b / 255;
        const cmax = Math.max(rf, gf, bf);
        const cmin = Math.min(rf, gf, bf);
        const delta = cmax - cmin;
        let h = 0;

        if (delta === 0) h = 0;
        else if (cmax === rf) h = 60 * (((gf - bf) / delta) % 6);
        else if (cmax === gf) h = 60 * (((bf - rf) / delta) + 2);
        else h = 60 * (((rf - gf) / delta) + 4);

        if (h < 0) h += 360;

        const s = cmax === 0 ? 0 : delta / cmax;
        const v = cmax;

        return { h, s, v };
    }

    setRGB(r, g, b) {
        const hsv = this.rgbToHsv(r, g, b);
        this.h = hsv.h;
        this.s = hsv.s;
        this.v = hsv.v;

        this.rInput.value = r;
        this.gInput.value = g;
        this.bInput.value = b;

        this.drawWheel();
        this.drawBar();
        this.updatePreview(r, g, b);
    }

    updateFromHSV() {
        const rgb = this.hsvToRgb(this.h, this.s, this.v);
        this.rInput.value = rgb.r;
        this.gInput.value = rgb.g;
        this.bInput.value = rgb.b;

        this.drawWheel();
        this.drawBar();
        this.updatePreview(rgb.r, rgb.g, rgb.b);
    }

    updatePreview(r, g, b) {
        if (this.preview) {
            this.preview.style.background = `rgb(${r}, ${g}, ${b})`;
        }
    }

    drawWheel() {
        const ctx = this.wheel.getContext('2d');
        const w = this.wheel.width;
        const h = this.wheel.height;
        const cx = w / 2;
        const cy = h / 2;
        const R = Math.min(w, h) / 2 - 2;
        const image = ctx.createImageData(w, h);

        for (let y = 0; y < h; y++) {
            for (let x = 0; x < w; x++) {
                const dx = x - cx;
                const dy = y - cy;
                const dist = Math.sqrt(dx * dx + dy * dy);

                const idx = (y * w + x) * 4;

                if (dist > R) {
                    image.data[idx + 3] = 0;
                    continue;
                }

                let ang = Math.atan2(dy, dx) * 180 / Math.PI;
                if (ang < 0) ang += 360;

                const sat = dist / R;
                const rgb = this.hsvToRgb(ang, sat, 1);

                image.data[idx] = rgb.r;
                image.data[idx + 1] = rgb.g;
                image.data[idx + 2] = rgb.b;
                image.data[idx + 3] = 255;
            }
        }

        ctx.putImageData(image, 0, 0);

        const markerAngle = this.h * Math.PI / 180;
        const markerRadius = this.s * R;
        const mx = cx + Math.cos(markerAngle) * markerRadius;
        const my = cy + Math.sin(markerAngle) * markerRadius;

        ctx.lineWidth = 2;
        ctx.strokeStyle = '#fff';
        ctx.beginPath();
        ctx.arc(mx, my, 7, 0, Math.PI * 2);
        ctx.stroke();

        ctx.lineWidth = 1;
        ctx.strokeStyle = '#000';
        ctx.beginPath();
        ctx.arc(mx, my, 9, 0, Math.PI * 2);
        ctx.stroke();
    }

    drawBar() {
        const ctx = this.bar.getContext('2d');
        const w = this.bar.width;
        const h = this.bar.height;

        const full = this.hsvToRgb(this.h, this.s, 1);
        const grad = ctx.createLinearGradient(0, 0, w, 0);
        grad.addColorStop(0, 'rgb(0,0,0)');
        grad.addColorStop(1, `rgb(${full.r}, ${full.g}, ${full.b})`);

        ctx.clearRect(0, 0, w, h);
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, w, h);

        ctx.strokeStyle = '#fff';
        ctx.strokeRect(0.5, 0.5, w - 1, h - 1);

        const x = this.v * (w - 1);
        ctx.beginPath();
        ctx.moveTo(x, 0);
        ctx.lineTo(x, h);
        ctx.lineWidth = 2;
        ctx.strokeStyle = '#fff';
        ctx.stroke();

        ctx.beginPath();
        ctx.moveTo(x + 2, 0);
        ctx.lineTo(x + 2, h);
        ctx.lineWidth = 1;
        ctx.strokeStyle = '#000';
        ctx.stroke();
    }

    pickWheel(e) {
        const rect = this.wheel.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const cx = this.wheel.width / 2;
        const cy = this.wheel.height / 2;
        const R = Math.min(this.wheel.width, this.wheel.height) / 2 - 2;

        let dx = x - cx;
        let dy = y - cy;
        let dist = Math.sqrt(dx * dx + dy * dy);

        if (dist > R) {
            dx *= R / dist;
            dy *= R / dist;
            dist = R;
        }

        let ang = Math.atan2(dy, dx) * 180 / Math.PI;
        if (ang < 0) ang += 360;

        this.h = ang;
        this.s = Math.max(0, Math.min(1, dist / R));
        this.updateFromHSV();
    }

    pickBar(e) {
        const rect = this.bar.getBoundingClientRect();
        const x = e.clientX - rect.left;
        this.v = Math.max(0, Math.min(1, x / this.bar.width));
        this.updateFromHSV();
    }
}
