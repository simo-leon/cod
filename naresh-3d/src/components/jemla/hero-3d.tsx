"use client";

import { useEffect, useRef } from "react";
import * as THREE from "three";

/**
 * Lightweight Three.js hero scene (in the spirit of the Naresh-Khatri
 * 3d-portfolio template): floating COD parcels + glowing rings with
 * pointer parallax. Pure enhancement — if WebGL is unavailable or the
 * visitor prefers reduced motion, nothing renders and the CSS gradient
 * hero behind it carries the section.
 */
export default function Hero3D() {
  const mountRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    const mount = mountRef.current;
    if (!mount) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    let renderer: THREE.WebGLRenderer;
    try {
      renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    } catch {
      return; // WebGL unavailable -> CSS fallback stays
    }

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, 1, 0.1, 100);
    camera.position.set(0, 0, 14);

    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    mount.appendChild(renderer.domElement);
    renderer.domElement.style.width = "100%";
    renderer.domElement.style.height = "100%";
    renderer.domElement.style.display = "block";

    scene.add(new THREE.AmbientLight(0xffffff, 0.55));
    const key = new THREE.DirectionalLight(0xffffff, 1.6);
    key.position.set(5, 8, 6);
    scene.add(key);
    const rose = new THREE.PointLight(0xe11d48, 60, 40);
    rose.position.set(-7, 3, 4);
    scene.add(rose);
    const amber = new THREE.PointLight(0xf59e0b, 50, 40);
    amber.position.set(7, -3, 4);
    scene.add(amber);
    const green = new THREE.PointLight(0x22c55e, 35, 40);
    green.position.set(0, -6, 5);
    scene.add(green);

    const group = new THREE.Group();
    scene.add(group);

    type Floater = {
      mesh: THREE.Mesh;
      baseY: number;
      speed: number;
      phase: number;
      spin: number;
    };
    const floaters: Floater[] = [];

    const parcelColors = [0xe11d48, 0xf59e0b, 0x22c55e, 0x3b82f6, 0xa855f7, 0xf43f5e, 0x14b8a6, 0xeab308];
    const positions: Array<[number, number, number, number]> = [
      [-5.6, 2.4, -1, 1.15],
      [5.8, 2.8, -2, 1.3],
      [-6.4, -2.2, -3, 1.5],
      [6.6, -2.6, -1.5, 1.05],
      [-3.4, 3.6, -4, 0.85],
      [3.6, -3.8, -4, 0.95],
      [-3.0, 4.4, -5, 0.8],
      [3.0, -4.4, -5, 0.9],
    ];

    positions.forEach(([x, y, z, s], i) => {
      const geo = new THREE.BoxGeometry(s, s, s);
      const mat = new THREE.MeshStandardMaterial({
        color: parcelColors[i % parcelColors.length],
        roughness: 0.35,
        metalness: 0.15,
      });
      const mesh = new THREE.Mesh(geo, mat);
      mesh.position.set(x, y, z);
      mesh.rotation.set(Math.random() * 0.8, Math.random() * 0.8, 0);
      // tape stripe across the parcel
      const tape = new THREE.Mesh(
        new THREE.BoxGeometry(s * 1.02, s * 0.28, s * 1.02),
        new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.6, transparent: true, opacity: 0.85 })
      );
      mesh.add(tape);
      group.add(mesh);
      floaters.push({ mesh, baseY: y, speed: 0.6 + Math.random() * 0.7, phase: Math.random() * Math.PI * 2, spin: 0.15 + Math.random() * 0.3 });
    });

    // glowing rings behind the headline
    const ringMat = new THREE.MeshBasicMaterial({ color: 0xf59e0b, transparent: true, opacity: 0.35 });
    const ring1 = new THREE.Mesh(new THREE.TorusGeometry(4.6, 0.035, 12, 128), ringMat);
    ring1.position.z = -6;
    group.add(ring1);
    const ring2 = new THREE.Mesh(
      new THREE.TorusGeometry(6.2, 0.03, 12, 128),
      new THREE.MeshBasicMaterial({ color: 0xe11d48, transparent: true, opacity: 0.25 })
    );
    ring2.position.z = -7;
    ring2.rotation.x = 0.4;
    group.add(ring2);

    // particle field
    const pGeo = new THREE.BufferGeometry();
    const pCount = 350;
    const pPos = new Float32Array(pCount * 3);
    for (let i = 0; i < pCount; i++) {
      pPos[i * 3] = (Math.random() - 0.5) * 26;
      pPos[i * 3 + 1] = (Math.random() - 0.5) * 15;
      pPos[i * 3 + 2] = -Math.random() * 9;
    }
    pGeo.setAttribute("position", new THREE.BufferAttribute(pPos, 3));
    const particles = new THREE.Points(
      pGeo,
      new THREE.PointsMaterial({ color: 0xfbbf24, size: 0.055, transparent: true, opacity: 0.8 })
    );
    group.add(particles);

    let targetX = 0;
    let targetY = 0;
    const onPointer = (e: PointerEvent) => {
      targetX = (e.clientX / window.innerWidth - 0.5) * 2;
      targetY = (e.clientY / window.innerHeight - 0.5) * 2;
    };
    window.addEventListener("pointermove", onPointer, { passive: true });

    const resize = () => {
      const w = mount.clientWidth || 1;
      const h = mount.clientHeight || 1;
      renderer.setSize(w, h, false);
      camera.aspect = w / h;
      // pull back on narrow screens so parcels frame the headline instead of covering it
      camera.position.z = camera.aspect < 0.8 ? 20 : camera.aspect < 1.2 ? 16.5 : 14;
      camera.updateProjectionMatrix();
    };
    resize();
    const ro = new ResizeObserver(resize);
    ro.observe(mount);

    let raf = 0;
    let running = true;
    const clock = new THREE.Clock();
    const tick = () => {
      if (!running) return;
      raf = requestAnimationFrame(tick);
      const t = clock.getElapsedTime();
      floaters.forEach((f) => {
        f.mesh.position.y = f.baseY + Math.sin(t * f.speed + f.phase) * 0.35;
        f.mesh.rotation.y += f.spin * 0.008;
        f.mesh.rotation.x += f.spin * 0.004;
      });
      ring1.rotation.z = t * 0.05;
      ring2.rotation.z = -t * 0.035;
      particles.rotation.y = t * 0.012;
      group.rotation.y += (targetX * 0.22 - group.rotation.y) * 0.04;
      group.rotation.x += (targetY * 0.14 - group.rotation.x) * 0.04;
      renderer.render(scene, camera);
    };
    tick();

    const onVis = () => {
      if (document.hidden) {
        running = false;
        cancelAnimationFrame(raf);
      } else if (!running) {
        running = true;
        clock.getDelta();
        tick();
      }
    };
    document.addEventListener("visibilitychange", onVis);

    return () => {
      running = false;
      cancelAnimationFrame(raf);
      ro.disconnect();
      window.removeEventListener("pointermove", onPointer);
      document.removeEventListener("visibilitychange", onVis);
      scene.traverse((obj) => {
        if (obj instanceof THREE.Mesh || obj instanceof THREE.Points) {
          obj.geometry.dispose();
          const m = obj.material as THREE.Material | THREE.Material[];
          (Array.isArray(m) ? m : [m]).forEach((mm) => mm.dispose());
        }
      });
      renderer.dispose();
      mount.removeChild(renderer.domElement);
    };
  }, []);

  return <div ref={mountRef} aria-hidden className="absolute inset-0 pointer-events-none" />;
}
