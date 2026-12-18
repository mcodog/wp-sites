/**
 * Shipshape: every figure on the site is one dot material.
 * A figure is a <figure data-shape> with a canvas; its points re-form into
 * another shape when data-shape changes (the hero's path switch does that),
 * and the cursor pushes them aside. The process diagram and the hero's deploy
 * log are wired up at the bottom.
 */
(() => {
	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const TAU = Math.PI * 2;

	// Seeded random so a shape looks the same on every visit
	const rng = (seed) => () => {
		seed = (seed * 1664525 + 1013904223) % 4294967296;
		return seed / 4294967296;
	};

	// ---- Shapes: each returns n points as [x, y, z] in roughly -1..1 ----

	const onSphere = (r, cx, cy, cz, rand) => {
		const u = rand() * 2 - 1;
		const t = rand() * TAU;
		const s = Math.sqrt(1 - u * u);
		return [cx + r * s * Math.cos(t), cy + r * u, cz + r * s * Math.sin(t)];
	};

	const shapes = {
		// A boat hull: half-ellipse cross-sections along the keel, a deck rim and a mast
		hull(n, rand) {
			const pts = [];
			const lift = 0.3;
			for (let i = 0; i < n; i++) {
				const pick = rand();
				if (pick < 0.06) {
					pts.push([0.05 + (rand() - 0.5) * 0.02, lift - rand() * 1.05, (rand() - 0.5) * 0.02]);
					continue;
				}
				// The sail: a triangle behind the mast, filled lightly
				if (pick < 0.24) {
					const a = rand(), b = rand();
					const [s, t] = a + b > 1 ? [1 - a, 1 - b] : [a, b];
					pts.push([0.0 - s * 0.72, lift - 0.12 - t * 0.88 - s * 0.05 + s * t * 0, (rand() - 0.5) * 0.015]);
					continue;
				}
				const u = rand() * 2 - 1;
				const bow = u > 0 ? 1 - Math.pow(u, 2.2) : 1 - Math.pow(-u, 6) * 0.6;
				const w = 0.42 * Math.sqrt(Math.max(bow, 0));
				const depth = 0.32 * (0.55 + 0.45 * Math.sqrt(Math.max(bow, 0)));
				if (pick < 0.34) {
					const side = rand() < 0.5 ? -1 : 1;
					pts.push([u * 1.05, lift, side * w]);
					continue;
				}
				const t = rand() * Math.PI;
				pts.push([u * 1.05, lift + Math.sin(t) * depth, Math.cos(t) * w]);
			}
			return pts;
		},

		// A crate: six faces, with the edges drawn denser
		crate(n, rand) {
			const s = 0.58;
			const pts = [];
			for (let i = 0; i < n; i++) {
				const p = [rand() * 2 - 1, rand() * 2 - 1, rand() * 2 - 1];
				const axis = Math.floor(rand() * 3);
				p[axis] = rand() < 0.5 ? -1 : 1;
				if (rand() < 0.35) {
					const other = (axis + 1 + Math.floor(rand() * 2)) % 3;
					p[other] = rand() < 0.5 ? -1 : 1;
				}
				// Slats across two faces
				if (rand() < 0.12) {
					p[1] = Math.round(p[1] * 2) / 2;
				}
				pts.push(p.map((v) => v * s));
			}
			return pts;
		},

		// Two spheres joined by a thin bridge
		link(n, rand) {
			const pts = [];
			for (let i = 0; i < n; i++) {
				const pick = rand();
				if (pick < 0.14) {
					const x = rand() * 0.8 - 0.4;
					const a = rand() * TAU;
					const r = 0.04 + 0.03 * Math.cos(x * Math.PI);
					pts.push([x, r * Math.sin(a), r * Math.cos(a)]);
				} else {
					const side = pick < 0.57 ? -1 : 1;
					pts.push(onSphere(0.32, side * 0.72, 0, 0, rand));
				}
			}
			return pts;
		},

		// Seven small spheres on a ring
		crew(n, rand) {
			const pts = [];
			const members = 7;
			for (let i = 0; i < n; i++) {
				if (rand() < 0.12) {
					const a = rand() * TAU;
					pts.push([0.7 * Math.cos(a), (rand() - 0.5) * 0.015, 0.7 * Math.sin(a)]);
					continue;
				}
				const m = Math.floor(rand() * members);
				const a = (m / members) * TAU;
				pts.push(onSphere(0.17, 0.7 * Math.cos(a), 0, 0.7 * Math.sin(a), rand));
			}
			return pts;
		},

		// Flat screens, drawn as dot outlines and fills
		'screen-table': (n, rand) => screen(n, rand, (add) => {
			add.frame(-1, -0.62, 2, 1.24);
			add.fill(-1, -0.62, 2, 0.16, 0.5);
			add.fill(-1, -0.46, 0.38, 1.08, 0.22);
			for (let r = 0; r < 6; r++) {
				const y = -0.34 + r * 0.16;
				add.line(-0.52, y + 0.1, 0.92, y + 0.1);
				add.fill(-0.52, y, 0.5 + ((r * 37) % 5) * 0.08, 0.05, 0.9);
				add.fill(0.6, y, 0.26, 0.06, r % 3 === 0 ? 1 : 0.35);
			}
		}),
		'screen-phone': (n, rand) => screen(n, rand, (add) => {
			add.frame(-0.4, -0.86, 0.8, 1.72);
			add.fill(-0.12, -0.82, 0.24, 0.05, 1);
			add.fill(-0.32, -0.66, 0.64, 0.42, 0.35);
			for (let r = 0; r < 5; r++) {
				const y = -0.14 + r * 0.17;
				add.frame(-0.32, y, 0.64, 0.12);
				add.fill(-0.27, y + 0.035, 0.05, 0.05, 1);
				add.fill(-0.17, y + 0.04, 0.3 - (r % 2) * 0.1, 0.03, 0.8);
			}
			add.fill(-0.32, 0.72, 0.64, 0.08, 0.9);
		}),
		'screen-calendar': (n, rand) => screen(n, rand, (add) => {
			add.frame(-1, -0.62, 2, 1.24);
			add.fill(-1, -0.62, 2, 0.14, 0.5);
			for (let c = 0; c <= 7; c++) add.line(-1 + c * (2 / 7), -0.48, -1 + c * (2 / 7), 0.62);
			for (let r = 0; r <= 4; r++) add.line(-1, -0.48 + r * 0.275, 1, -0.48 + r * 0.275);
			[[0, 0, 1], [2, 1, 2], [4, 0, 1], [1, 2, 1], [5, 3, 1], [3, 3, 1], [6, 1, 1]].forEach(([c, r, h]) => {
				add.fill(-1 + c * (2 / 7) + 0.03, -0.45 + r * 0.275, 2 / 7 - 0.06, 0.275 * h - 0.06, 0.8);
			});
		}),
	};

	// A flat drawing on the z = 0 plane: outlines get a share of points, fills the rest
	function screen(n, rand, draw) {
		const parts = [];
		const add = {
			line: (x1, y1, x2, y2) => parts.push({ kind: 'line', x1, y1, x2, y2, weight: Math.hypot(x2 - x1, y2 - y1) * 0.6 }),
			frame: (x, y, w, h) => {
				add.line(x, y, x + w, y);
				add.line(x + w, y, x + w, y + h);
				add.line(x + w, y + h, x, y + h);
				add.line(x, y + h, x, y);
			},
			fill: (x, y, w, h, density) => parts.push({ kind: 'fill', x, y, w, h, weight: w * h * 9 * density }),
		};
		draw(add);
		const total = parts.reduce((s, p) => s + p.weight, 0);
		const pts = [];
		for (let i = 0; i < n; i++) {
			let pick = rand() * total;
			const part = parts.find((p) => (pick -= p.weight) <= 0) || parts[parts.length - 1];
			const t = rand();
			const z = (rand() - 0.5) * 0.02;
			if (part.kind === 'line') {
				pts.push([part.x1 + (part.x2 - part.x1) * t, part.y1 + (part.y2 - part.y1) * t, z]);
			} else {
				pts.push([part.x + part.w * t, part.y + part.h * rand(), z]);
			}
		}
		return pts;
	}

	const FLAT = new Set(['screen-table', 'screen-phone', 'screen-calendar']);

	// ---- The figure renderer ----

	class Figure {
		constructor(el) {
			this.el = el;
			this.canvas = el.querySelector('canvas');
			this.ctx = this.canvas.getContext('2d');
			this.small = el.classList.contains('ss-figure--small');
			this.n = this.small ? 1100 : FLAT.has(el.dataset.shape) ? 2400 : window.innerWidth < 700 ? 3600 : 6400;
			this.pos = new Float32Array(this.n * 3);
			this.from = new Float32Array(this.n * 3);
			this.to = new Float32Array(this.n * 3);
			this.push = new Float32Array(this.n * 2);
			this.angle = 0.6;
			this.morph = 1;
			this.pointer = null;
			this.visible = false;
			this.setShape(el.dataset.shape, true);

			new ResizeObserver(() => this.resize()).observe(this.canvas);
			new IntersectionObserver(([entry]) => {
				this.visible = entry.isIntersecting;
				if (this.visible) this.start();
			}).observe(el);

			if (!reduceMotion && !this.small) {
				el.addEventListener('pointermove', (e) => {
					const r = this.canvas.getBoundingClientRect();
					this.pointer = [(e.clientX - r.left) * this.dpr, (e.clientY - r.top) * this.dpr];
					this.start();
				});
				el.addEventListener('pointerleave', () => (this.pointer = null));
			}
		}

		setShape(name, instant = false) {
			const make = shapes[name] || shapes.hull;
			this.flat = FLAT.has(name);
			const pts = make(this.n, rng(name.length * 7919 + 17));
			// Centre the form on its own bounding box so the fit below isn't spent on empty space
			const mid = (k) => (Math.min(...pts.map((p) => p[k])) + Math.max(...pts.map((p) => p[k]))) / 2;
			const [cx, cy, cz] = [mid(0), mid(1), mid(2)];
			pts.forEach((p) => { p[0] -= cx; p[1] -= cy; p[2] -= cz; });
			this.from.set(this.pos);
			pts.forEach((p, i) => this.to.set(p, i * 3));
			// The shape's bounding radius, so every form fits its frame whatever way it turns
			this.fromExtent = this.extent || 1;
			this.fromExtentY = this.extentY || 1;
			// Turning forms sweep their xz radius across the width; height is the y reach plus the pitch's tilt
			this.toExtent = Math.max(...pts.map(([x, , z]) => Math.hypot(x, z)));
			this.toExtentY = Math.max(...pts.map(([, y]) => Math.abs(y))) + 0.22 * this.toExtent;
			this.extX = Math.max(...pts.map(([x]) => Math.abs(x)));
			this.extY = Math.max(...pts.map(([, y]) => Math.abs(y)));
			if (instant || reduceMotion) {
				this.pos.set(this.to);
				this.extent = this.toExtent;
				this.extentY = this.toExtentY;
				this.morph = 1;
			} else {
				this.morph = 0;
			}
			this.shape = name;
			this.start();
		}

		resize() {
			this.dpr = Math.min(window.devicePixelRatio || 1, 2);
			const { width, height } = this.canvas.getBoundingClientRect();
			this.canvas.width = Math.round(width * this.dpr);
			this.canvas.height = Math.round(height * this.dpr);
			this.draw();
		}

		start() {
			if (this.running || !this.visible) return;
			this.running = true;
			this.last = performance.now();
			requestAnimationFrame((t) => this.frame(t));
		}

		frame(now) {
			const dt = Math.min(now - this.last, 50);
			this.last = now;

			if (this.morph < 1) {
				this.morph = Math.min(1, this.morph + dt / 1100);
				const k = 1 - Math.pow(1 - this.morph, 4);
				for (let i = 0; i < this.pos.length; i++) {
					this.pos[i] = this.from[i] + (this.to[i] - this.from[i]) * k;
				}
				this.extent = this.fromExtent + (this.toExtent - this.fromExtent) * k;
				this.extentY = this.fromExtentY + (this.toExtentY - this.fromExtentY) * k;
			}
			if (!reduceMotion) this.angle += dt * (this.flat ? 0.00018 : 0.00022);

			const moving = this.draw();
			// Keep going while visible and animated; a still figure stops drawing
			if (this.visible && (!reduceMotion || this.morph < 1 || moving)) {
				requestAnimationFrame((t) => this.frame(t));
			} else {
				this.running = false;
			}
		}

		draw() {
			const { ctx, canvas } = this;
			const w = canvas.width;
			const h = canvas.height;
			if (!w || !h) return false;
			ctx.clearRect(0, 0, w, h);
			ctx.fillStyle = getComputedStyle(this.el).color;

			// Flat screens fill their frame; solid forms keep a margin so dots pushed by the cursor stay inside
			const fill = this.flat ? 0.98 : this.small ? 0.82 : 0.92;
			const scale = this.flat
				? Math.min(w / 2 / (this.extX * 1.08), h / 2 / (this.extY * 1.12)) * fill
				: Math.min(w / 2 / (this.extent || 1), h / 2 / (this.extentY || 1)) * fill;
			// The ship rocks at a three-quarter view so its profile always reads; other shapes turn
			const yaw = this.flat
				? Math.sin(this.angle * 3) * 0.22 - 0.25
				: this.shape === 'hull' ? -0.5 + Math.sin(this.angle * 2.2) * 0.45 : this.angle;
			const pitch = this.flat ? 0.18 : 0.38;
			const cy = Math.cos(yaw), sy = Math.sin(yaw), cp = Math.cos(pitch), sp = Math.sin(pitch);
			const radius = 90 * this.dpr;
			const dot = this.dpr * (this.small ? 1.1 : 1.35);
			let moving = false;

			for (let i = 0; i < this.n; i++) {
				const x0 = this.pos[i * 3], y0 = this.pos[i * 3 + 1], z0 = this.pos[i * 3 + 2];
				const x1 = x0 * cy - z0 * sy;
				const z1 = x0 * sy + z0 * cy;
				const y1 = y0 * cp - z1 * sp;
				const z2 = y0 * sp + z1 * cp;
				const persp = 3.2 / (3.2 + z2);
				let sx = w / 2 + x1 * scale * persp;
				let syy = h / 2 + y1 * scale * persp;

				// The cursor shoves nearby dots outward; they spring back
				let px = this.push[i * 2], py = this.push[i * 2 + 1];
				if (this.pointer) {
					const dx = sx + px - this.pointer[0];
					const dy = syy + py - this.pointer[1];
					const d = Math.hypot(dx, dy);
					if (d < radius && d > 0.01) {
						const f = ((radius - d) / radius) * 7 * this.dpr;
						px += (dx / d) * f;
						py += (dy / d) * f;
					}
				}
				px *= 0.9;
				py *= 0.9;
				if (Math.abs(px) + Math.abs(py) > 0.05) moving = true;
				this.push[i * 2] = px;
				this.push[i * 2 + 1] = py;

				// Near dots are darker and larger; far ones fade, so the form reads as a volume
				const depth = Math.min(1, Math.max(0, (1 - z2 * 1.4) / 2));
				ctx.globalAlpha = 0.12 + 0.88 * depth * depth;
				const s = dot * (0.6 + depth * 0.9);
				ctx.fillRect(sx + px, syy + py, s, s);
			}
			ctx.globalAlpha = 1;
			return moving;
		}
	}

	const figures = new Map();
	document.querySelectorAll('.ss-figure[data-shape]').forEach((el) => figures.set(el, new Figure(el)));

	// ---- Hero: the path switch re-forms the figure ----

	const hero = document.querySelector('[data-figure="hero"]');
	if (hero) {
		const fig = figures.get(hero);
		const caption = hero.querySelector('[data-caption]');
		const readout = hero.querySelector('[data-readout]');
		const index = hero.querySelectorAll('.ss-forms span');
		const order = ['hull', 'crate', 'link', 'crew'];
		const captions = {
			hull: 'Fig. 1: A ship, 6,400 points',
			crate: 'Fig. 1: Hire us. A crate, packed for shipping',
			link: 'Fig. 1: Refer a client. Two parties, linked',
			crew: 'Fig. 1: Join the team. A crew of seven',
		};
		const show = (name) => {
			if (fig.shape === name) return;
			fig.setShape(name);
			caption.textContent = captions[name];
			const i = order.indexOf(name);
			if (readout) readout.textContent = `Form ${i + 1} of 4`;
			index.forEach((el, n) => el.classList.toggle('is-on', n === i));
		};
		const items = document.querySelectorAll('.ss-switch__item');
		items.forEach((item) => {
			item.addEventListener('pointerenter', () => show(item.dataset.shape));
			item.addEventListener('focus', () => show(item.dataset.shape));
		});
		document.querySelector('.ss-switch')?.addEventListener('pointerleave', () => show('hull'));
		document.querySelector('.ss-switch')?.addEventListener('focusout', (e) => {
			if (!e.currentTarget.contains(e.relatedTarget)) show('hull');
		});
	}

	// ---- The deploy log types itself once, when it comes into view ----

	document.querySelectorAll('.ss-terminal').forEach((term) => {
		const lines = term.querySelectorAll('.ss-terminal__lines li');
		if (reduceMotion) {
			lines.forEach((li) => li.classList.add('is-in'));
			return;
		}
		term.classList.add('is-typing');
		new IntersectionObserver(([entry], obs) => {
			if (!entry.isIntersecting) return;
			obs.disconnect();
			lines.forEach((li, i) => setTimeout(() => li.classList.add('is-in'), 400 + i * 520));
		}, { threshold: 0.6 }).observe(term);
	});

	// ---- Process: the diagram follows the step being read ----

	document.querySelectorAll('.ss-process').forEach((section) => {
		const steps = [...section.querySelectorAll('.ss-step')];
		const nodes = [...section.querySelectorAll('.ss-diagram__node')];
		const run = section.querySelector('.ss-diagram__run');
		const label = section.querySelector('[data-diagram-label]');
		if (!steps.length || !run) return;
		const length = run.getTotalLength();
		const stops = [0, 0.29, 0.71, 1];
		run.style.strokeDasharray = `${length}`;

		const setActive = (index) => {
			steps.forEach((s, i) => s.classList.toggle('is-current', i === index));
			nodes.forEach((n, i) => {
				n.classList.toggle('is-done', i < index);
				n.classList.toggle('is-current', i === index);
			});
			run.style.strokeDashoffset = `${length * (1 - stops[index])}`;
			label.textContent = steps[index].querySelector('.ss-step__when')?.textContent ?? '';
		};
		setActive(0);

		const io = new IntersectionObserver((entries) => {
			entries.forEach((entry) => {
				if (entry.isIntersecting) setActive(steps.indexOf(entry.target));
			});
		}, { rootMargin: '-45% 0px -45% 0px' });
		steps.forEach((s) => io.observe(s));
	});
})();
