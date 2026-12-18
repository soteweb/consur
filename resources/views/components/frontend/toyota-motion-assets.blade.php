@props(['motionMap' => []])

{{-- Configuración calibrada de ruedas (perfil-90) y luces LED para modelos Toyota --}}
<script type="application/json" id="toyota-motion-config">
    {!! json_encode($motionMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>

<style>
    /* Evita cualquier destello de la imagen estática antes de que el vehículo entre rodando */
    .toyota-card-stage[data-has-motion="1"]:not([data-roll-done="1"]) .toyota-lateral-img,
    .toyota-card-stage[data-has-motion="1"]:not([data-roll-done="1"]) .toyota-hover-layer {
        visibility: hidden;
    }
    @media (prefers-reduced-motion: reduce) {
        .toyota-card-stage[data-has-motion="1"] .toyota-lateral-img,
        .toyota-card-stage[data-has-motion="1"] .toyota-hover-layer {
            visibility: visible !important;
        }
    }
    .toyota-card-led {
        transform: translate(-50%, -50%) scale(calc(var(--lamp-scale, 1) * 0.6));
        width: 0;
        height: 0;
        opacity: 0;
        transition: opacity 0.3s ease, transform 0.35s cubic-bezier(0.2, 0.85, 0.3, 1);
    }
    .group:hover .toyota-card-led,
    .group:focus-within .toyota-card-led {
        opacity: 1;
        transform: translate(-50%, -50%) scale(var(--lamp-scale, 1));
    }
    .toyota-card-led-core {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 11px;
        height: 8px;
        transform: translate(-50%, -50%);
        border-radius: 9999px;
        background: radial-gradient(circle, #ffffff 0%, #e0f6ff 55%, rgba(186, 230, 253, 0) 100%);
        box-shadow:
            0 0 10px 3px rgba(255, 255, 255, 0.98),
            0 0 22px 6px rgba(56, 189, 248, 0.65);
    }
    .toyota-card-led-halo {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 52px;
        height: 32px;
        transform: translate(-50%, -50%);
        border-radius: 9999px;
        background: radial-gradient(ellipse at center, rgba(255, 255, 255, 0.92) 0%, rgba(186, 230, 253, 0.55) 36%, rgba(56, 189, 248, 0.16) 65%, transparent 100%);
        mix-blend-mode: screen;
    }
    .toyota-card-led-streak {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 72px;
        height: 2.5px;
        transform: translate(-50%, -50%) rotate(-4deg);
        border-radius: 9999px;
        background: linear-gradient(90deg, transparent 0%, rgba(186, 230, 253, 0.55) 28%, rgba(255, 255, 255, 0.98) 50%, rgba(186, 230, 253, 0.55) 72%, transparent 100%);
        filter: blur(0.5px);
    }
    .toyota-card-led-beam {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 82px;
        height: 50px;
        transform: translate(-74%, -18%) rotate(-14deg);
        background: radial-gradient(ellipse at 72% 28%, rgba(224, 242, 254, 0.55) 0%, rgba(125, 211, 252, 0.18) 45%, transparent 75%);
        filter: blur(4px);
    }
    .toyota-card-floor-glow {
        left: 0%;
        bottom: 4%;
        width: 46%;
        height: 24%;
        border-radius: 9999px;
        background: radial-gradient(ellipse at center, rgba(186, 230, 253, 0.55) 0%, rgba(56, 189, 248, 0.18) 50%, transparent 80%);
        filter: blur(8px);
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    .group:hover .toyota-card-floor-glow,
    .group:focus-within .toyota-card-floor-glow {
        opacity: 1;
    }
</style>

<script>
    (function () {
        const imgCache = new Map();
        let motionMap = null;
        let observer = null;
        let batchStagger = 0;
        let batchResetTimer = null;

        function getMotionMap() {
            if (motionMap && Object.keys(motionMap).length > 0) {
                return motionMap;
            }
            const el = document.getElementById('toyota-motion-config');
            if (el) {
                try {
                    motionMap = JSON.parse(el.textContent || '{}');
                } catch (e) {
                    motionMap = {};
                }
            } else {
                motionMap = {};
            }
            return motionMap;
        }

        function loadImage(src) {
            if (!src) {
                return Promise.resolve(null);
            }
            if (imgCache.has(src)) {
                return imgCache.get(src);
            }
            const p = new Promise((resolve) => {
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = () => resolve(null);
                img.src = src;
            });
            imgCache.set(src, p);
            return p;
        }

        function computeContain(img, w, h) {
            const ia = img.naturalWidth / img.naturalHeight;
            const ba = w / h;
            if (ia > ba) {
                const drawW = w;
                const drawH = w / ia;
                return { drawW, drawH, baseX: 0, baseY: (h - drawH) / 2 };
            }
            const drawH = h;
            const drawW = h * ia;
            return { drawW, drawH, baseX: (w - drawW) / 2, baseY: 0 };
        }

        function drawLayer(ctx, img, wheels, boxW, boxH, originX, offsetX, wheelAngle, pitchDeg, alpha, scaleX) {
            if (!img || alpha <= 0.001) {
                return;
            }
            const { drawW, drawH, baseX: relX, baseY } = computeContain(img, boxW, boxH);
            const baseX = originX + relX;

            ctx.save();
            ctx.globalAlpha = alpha;

            const pivotX = baseX + drawW * 0.48 + offsetX;
            const pivotY = baseY + drawH * 0.72;
            ctx.translate(pivotX, pivotY);
            if (scaleX !== 1) {
                ctx.scale(scaleX, 1);
            }
            if (pitchDeg) {
                ctx.rotate((pitchDeg * Math.PI) / 180);
            }
            ctx.translate(-pivotX + offsetX, -pivotY);

            ctx.drawImage(img, baseX, baseY, drawW, drawH);

            // Giro circular exacto de las ruedas sobre el perfil 90°
            if (wheels && wheels.length && Math.abs(wheelAngle) > 0.0005) {
                for (const w of wheels) {
                    const cx = baseX + drawW * w.cx;
                    const cy = baseY + drawH * w.cy;
                    const r = drawH * w.rH;
                    if (r < 2) {
                        continue;
                    }

                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(cx, cy, r, 0, Math.PI * 2);
                    ctx.clip();

                    ctx.translate(cx, cy);
                    ctx.rotate(wheelAngle);
                    ctx.translate(-cx, -cy);
                    ctx.drawImage(img, baseX, baseY, drawW, drawH);
                    ctx.restore();

                    // Sombra fija superior del guardabarros
                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(cx, cy, r, 0, Math.PI * 2);
                    ctx.clip();
                    const grad = ctx.createLinearGradient(cx, cy - r, cx, cy - r * 0.25);
                    grad.addColorStop(0, 'rgba(15, 23, 42, 0.22)');
                    grad.addColorStop(1, 'rgba(15, 23, 42, 0)');
                    ctx.fillStyle = grad;
                    ctx.fillRect(cx - r, cy - r, r * 2, r * 0.85);
                    ctx.restore();
                }
            }

            ctx.restore();
        }

        async function playCardRoll(stageEl, delay) {
            if (stageEl.dataset.rollStarted === '1') {
                return;
            }
            stageEl.dataset.rollStarted = '1';

            const slug = stageEl.dataset.slug;
            const parkedSrc = stageEl.dataset.parked;
            const cfg = getMotionMap()[slug];
            const canvas = stageEl.querySelector('.toyota-roll-canvas');
            const lateralImgEl = stageEl.querySelector('.toyota-lateral-img');

            if (!cfg || !cfg.lateral || !canvas || !lateralImgEl) {
                stageEl.dataset.rollDone = '1';
                return;
            }

            // Precargar imagen 3/4 en segundo plano para que el primer hover sea instantáneo
            loadImage(parkedSrc);

            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                stageEl.dataset.rollDone = '1';
                return;
            }

            const lateralImg = await loadImage(cfg.lateral);

            if (!lateralImg || !stageEl.isConnected) {
                stageEl.dataset.rollDone = '1';
                return;
            }

            const rect = canvas.getBoundingClientRect();
            const cssW = Math.max(Math.round(rect.width) || 340, 230);
            const cssH = 110;
            const carBoxW = 230;
            const carBoxH = 110;
            const originX = (cssW - carBoxW) / 2;

            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            canvas.width = Math.round(cssW * dpr);
            canvas.height = Math.round(cssH * dpr);
            const ctx = canvas.getContext('2d');

            canvas.style.opacity = '1';

            const startOffset = cssW - originX + 24;
            const wheelRadiusPx = (cfg.wheels && cfg.wheels.length)
                ? carBoxH * cfg.wheels[0].rH
                : carBoxH * 0.16;

            const totalDuration = 1350;
            const startTime = performance.now() + delay;

            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            ctx.clearRect(0, 0, cssW, cssH);

            const step = (now) => {
                if (!stageEl.isConnected) {
                    return;
                }
                const elapsed = now - startTime;
                if (elapsed < 0) {
                    requestAnimationFrame(step);
                    return;
                }

                const t = Math.min(elapsed / totalDuration, 1);
                const eased = 1 - Math.pow(1 - t, 3.3);
                const offsetX = startOffset * (1 - eased);

                const distanceTraveled = startOffset - offsetX;
                const wheelAngle = -(distanceTraveled / Math.max(wheelRadiusPx, 8));

                let pitchDeg = 0;
                if (t > 0.68 && t < 1) {
                    const bt = (t - 0.68) / 0.32;
                    pitchDeg = -Math.sin(bt * Math.PI) * 0.95 * (1 - bt * 0.35);
                }

                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                ctx.clearRect(0, 0, cssW, cssH);

                drawLayer(ctx, lateralImg, cfg.wheels, carBoxW, carBoxH, originX, offsetX, wheelAngle, pitchDeg, 1, 1);

                if (t < 1) {
                    requestAnimationFrame(step);
                } else {
                    // Revelar el perfil plano 90° antes de ocultar el canvas (evita parpadeo de 1 frame)
                    stageEl.dataset.rollDone = '1';
                    requestAnimationFrame(() => {
                        canvas.style.opacity = '0';
                        ctx.clearRect(0, 0, cssW, cssH);
                    });
                }
            };

            requestAnimationFrame(step);
        }

        function ensureObserver() {
            if (observer) {
                return observer;
            }
            if (!('IntersectionObserver' in window)) {
                return null;
            }
            observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        observer.unobserve(el);
                        const delay = Math.min(batchStagger, 5) * 140;
                        batchStagger++;
                        clearTimeout(batchResetTimer);
                        batchResetTimer = setTimeout(() => {
                            batchStagger = 0;
                        }, 280);
                        playCardRoll(el, delay);
                    }
                });
            }, { threshold: 0.05 });
            return observer;
        }

        window.initToyotaRollStage = function (el) {
            if (!el || el.dataset.rollObserved === '1') {
                return;
            }
            el.dataset.rollObserved = '1';
            const obs = ensureObserver();
            if (obs) {
                obs.observe(el);
            } else {
                playCardRoll(el, 0);
            }
        };
    })();
</script>
