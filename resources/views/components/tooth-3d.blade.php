@props(['class' => '', 'color' => '#00326b', 'rotacion' => true])

<div class="{{ $class }}" style="position:relative; width:100%; height:100%; min-height:180px; overflow:hidden; border-radius:0.75rem; background:radial-gradient(ellipse at center, #ffffff 0%, #e6e8ea 100%);" data-color="{{ $color }}" data-rotacion="{{ $rotacion ? 'true' : 'false' }}" {{ $attributes }}>
    <div class="tooth-3d-container" style="width:100%;height:100%;"></div>
</div>

@once
    @push('scripts')
        <script>
            window.iniciarTooth3D = function() {
                document.querySelectorAll('.tooth-3d-container').forEach(el => {
                    if (el.dataset.tooth3dInicializado === 'true') return;
                    el.dataset.tooth3dInicializado = 'true';

                    const parent = el.parentElement;
                    const color = parent.dataset.color || '#00326b';
                    const rotar = parent.dataset.rotacion !== 'false';

                    const scene = new THREE.Scene();
                    const camera = new THREE.PerspectiveCamera(35, 1, 0.1, 1000);
                    camera.position.set(0, 0, 7);
                    camera.lookAt(0, 0, 0);

                    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
                    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
                    renderer.toneMapping = THREE.ACESFilmicToneMapping;
                    renderer.toneMappingExposure = 1.0;
                    el.appendChild(renderer.domElement);

                    const luzAmb = new THREE.AmbientLight(0xffffff, 0.6);
                    scene.add(luzAmb);
                    const luzKey = new THREE.DirectionalLight(0xffffff, 1.4);
                    luzKey.position.set(4, 5, 5);
                    scene.add(luzKey);
                    const luzFill = new THREE.DirectionalLight(0xc4d7ff, 0.6);
                    luzFill.position.set(-4, 2, 3);
                    scene.add(luzFill);
                    const luzRim = new THREE.DirectionalLight(0x93f2f2, 0.5);
                    luzRim.position.set(0, -3, -4);
                    scene.add(luzRim);

                    const fbColor = new THREE.Color(color);
                    const fbxLoader = new THREE.FBXLoader();
                    fbxLoader.load(
                        '/models/tooth.FBX',
                        function(fbx) {
                            const box = new THREE.Box3().setFromObject(fbx);
                            const size = box.getSize(new THREE.Vector3());
                            const center = box.getCenter(new THREE.Vector3());
                            const maxDim = Math.max(size.x, size.y, size.z);
                            const escala = 1.8 / maxDim;
                            fbx.scale.setScalar(escala);
                            fbx.position.sub(center.multiplyScalar(escala));

                            fbx.traverse(function(child) {
                                if (child.isMesh) {
                                    child.castShadow = true;
                                    child.receiveShadow = true;
                                    if (child.material) {
                                        if (Array.isArray(child.material)) {
                                            child.material.forEach(function(m) {
                                                if (m.color) m.color.copy(fbColor);
                                            });
                                        } else if (child.material.color) {
                                            child.material.color.copy(fbColor);
                                        }
                                    }
                                }
                            });

                            scene.add(fbx);

                            parent._fbxLoaded = true;
                        },
                        function(progress) {},
                        function(error) {
                            console.error('[tooth-3d] Error cargando FBX:', error);
                            el.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#737780;font-size:0.85rem;text-align:center;padding:1rem;">Error cargando modelo 3D</div>';
                        }
                    );

                    function ajustarTamano() {
                        const w = parent.clientWidth;
                        const h = parent.clientHeight;
                        if (w === 0 || h === 0) return;
                        renderer.setSize(w, h, false);
                        camera.aspect = w / h;
                        const distancia = Math.max(4, 7 * (h / 280));
                        camera.position.set(0, 0, distancia);
                        camera.lookAt(0, 0, 0);
                        camera.updateProjectionMatrix();
                    }
                    ajustarTamano();

                    function animar() {
                        requestAnimationFrame(animar);
                        if (rotar && parent._fbxLoaded) {
                            scene.children.forEach(function(child) {
                                if (child.isGroup || (child.type === 'Group')) {
                                    child.rotation.y += 0.008;
                                }
                            });
                        }
                        renderer.render(scene, camera);
                    }
                    animar();

                    const obs = new ResizeObserver(() => {
                        ajustarTamano();
                    });
                    obs.observe(parent);

                    parent._dispose = () => {
                        obs.disconnect();
                        renderer.dispose();
                        renderer.forceContextLoss();
                    };
                });
            };
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/fflate@0.8.2/umd/index.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/FBXLoader.js" onload="iniciarTooth3D()"></script>
    @endpush
@endonce
