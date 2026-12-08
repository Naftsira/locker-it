import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

const W = 1.0; // lebar
const H = 1.6; // tinggi
const D = 0.8; // kedalaman
const T = 0.04; // tebal panel
const OPEN_ANGLE = -1.9; // radian; negatif = pintu berayun keluar, ke arah kamera

export type LockerScene = {
    setDoor(open: boolean, instant?: boolean): void;
    dispose(): void;
};

function box(
    w: number,
    h: number,
    d: number,
    material: THREE.Material,
    x: number,
    y: number,
    z: number,
): THREE.Mesh {
    const mesh = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), material);
    mesh.position.set(x, y, z);
    mesh.castShadow = true;
    mesh.receiveShadow = true;
    return mesh;
}

export function createLockerScene(canvas: HTMLCanvasElement): LockerScene {
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;

    const scene = new THREE.Scene();
    scene.background = new THREE.Color('#0a0a0a');

    const camera = new THREE.PerspectiveCamera(40, 1, 0.1, 50);
    camera.position.set(1.9, 1.5, 3.2);

    const controls = new OrbitControls(camera, canvas);
    controls.target.set(0, H / 2, 0);
    controls.enableDamping = true;
    controls.enablePan = false;
    controls.minDistance = 2;
    controls.maxDistance = 6;
    controls.maxPolarAngle = Math.PI / 2 - 0.05;
    controls.update();

    scene.add(new THREE.AmbientLight('#ffffff', 0.7));
    const sun = new THREE.DirectionalLight('#ffffff', 2.2);
    sun.position.set(2.5, 4, 3);
    sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024);
    scene.add(sun);

    const floor = new THREE.Mesh(
        new THREE.PlaneGeometry(12, 12),
        new THREE.MeshStandardMaterial({ color: '#1a1a1a', roughness: 0.9 }),
    );
    floor.rotation.x = -Math.PI / 2;
    floor.receiveShadow = true;
    scene.add(floor);

    const bodyMat = new THREE.MeshStandardMaterial({
        color: '#2b2b2b',
        roughness: 0.55,
        metalness: 0.4,
    });
    const innerMat = new THREE.MeshStandardMaterial({
        color: '#d9d9d9',
        roughness: 0.8,
    });
    const doorMat = new THREE.MeshStandardMaterial({
        color: '#FFE500',
        roughness: 0.45,
        metalness: 0.2,
    });
    const handleMat = new THREE.MeshStandardMaterial({
        color: '#000000',
        roughness: 0.4,
        metalness: 0.6,
    });

    // Badan loker: panel belakang (terang agar isi terlihat), kiri, kanan, atas, bawah, satu rak.
    const locker = new THREE.Group();
    locker.name = 'Locker';
    locker.add(box(W, H, T, innerMat, 0, H / 2, -D / 2 + T / 2));
    locker.add(box(T, H, D, bodyMat, -W / 2 + T / 2, H / 2, 0));
    locker.add(box(T, H, D, bodyMat, W / 2 - T / 2, H / 2, 0));
    locker.add(box(W, T, D, bodyMat, 0, H - T / 2, 0));
    locker.add(box(W, T, D, bodyMat, 0, T / 2, 0));
    locker.add(box(W - 2 * T, T / 2, D - T, innerMat, 0, H * 0.55, 0));

    // Pintu: engsel di tepi kiri depan. Model GLB nanti harus menyediakan objek bernama "Door".
    const door = new THREE.Group();
    door.name = 'Door';
    door.position.set(-W / 2, 0, D / 2);
    door.add(box(W, H - 0.02, T, doorMat, W / 2, H / 2, T / 2));
    door.add(box(0.05, 0.22, 0.06, handleMat, W - 0.12, H * 0.5, T + 0.03));
    locker.add(door);
    scene.add(locker);

    let target = 0;
    let frame: number | null = null;
    let previousTime = 0;

    function requestRender() {
        if (frame === null) frame = requestAnimationFrame(render);
    }

    function render(time: number) {
        frame = null;
        const dt = Math.min((time - previousTime) / 1000, 0.1);
        previousTime = time;
        if (Math.abs(target - door.rotation.y) > 0.001) {
            door.rotation.y +=
                (target - door.rotation.y) * (1 - Math.exp(-dt * 6));
            requestRender();
        } else {
            door.rotation.y = target;
        }
        controls.update();
        renderer.render(scene, camera);
    }
    controls.addEventListener('change', requestRender);

    const resize = () => {
        const w = canvas.clientWidth;
        const h = canvas.clientHeight;
        if (w === 0 || h === 0) return;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        requestRender();
    };
    const observer = new ResizeObserver(resize);
    observer.observe(canvas);
    resize();

    return {
        setDoor(open, instant = false) {
            target = open ? OPEN_ANGLE : 0;
            if (instant) door.rotation.y = target;
            previousTime = performance.now();
            requestRender();
        },
        dispose() {
            if (frame !== null) cancelAnimationFrame(frame);
            controls.removeEventListener('change', requestRender);
            observer.disconnect();
            controls.dispose();
            scene.traverse((o) => {
                if (o instanceof THREE.Mesh) {
                    o.geometry.dispose();
                    const mats = Array.isArray(o.material)
                        ? o.material
                        : [o.material];
                    mats.forEach((m) => m.dispose());
                }
            });
            renderer.dispose();
        },
    };
}
