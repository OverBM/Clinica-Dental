export function crearEscenaTooth(el, color = '#00326b', rotacion = true) {
    import('three').then(({ Scene, PerspectiveCamera, WebGLRenderer, ConeGeometry, CylinderGeometry, SphereGeometry, MeshPhysicalMaterial, Mesh, Group, AmbientLight, DirectionalLight, Color }) => {
        if (!el) return;

        const scene = new Scene();
        const camera = new PerspectiveCamera(35, el.clientWidth / el.clientHeight, 0.1, 100);
        camera.position.set(0, 0, 6);

        const renderer = new WebGLRenderer({ antialias: true, alpha: true });
        renderer.setSize(el.clientWidth, el.clientHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.toneMapping = 3;
        renderer.toneMappingExposure = 1.2;
        el.appendChild(renderer.domElement);

        const mat = new MeshPhysicalMaterial({
            color: new Color(color),
            metalness: 0.05,
            roughness: 0.3,
            clearcoat: 0.4,
            clearcoatRoughness: 0.2,
            envMapIntensity: 0.6,
        });

        // Corona del diente (esfera aplanada)
        const corona = new Mesh(new SphereGeometry(1.2, 32, 32), mat);
        corona.scale.set(1, 0.7, 0.9);
        corona.position.y = 0.3;

        // Cuello (cilindro)
        const cuello = new Mesh(new CylinderGeometry(0.9, 0.8, 0.6, 24), mat);
        cuello.position.y = -0.3;

        // Raices (2 conos)
        const raiz1 = new Mesh(new ConeGeometry(0.4, 0.8, 16), mat);
        raiz1.position.set(-0.25, -0.9, 0);

        const raiz2 = new Mesh(new ConeGeometry(0.4, 0.8, 16), mat);
        raiz2.position.set(0.25, -0.9, 0);

        const grupo = new Group();
        grupo.add(corona, cuello, raiz1, raiz2);
        scene.add(grupo);

        const luzAmb = new AmbientLight(0xffffff, 0.6);
        scene.add(luzAmb);
        const luzDir = new DirectionalLight(0xffffff, 1.2);
        luzDir.position.set(5, 5, 5);
        scene.add(luzDir);
        const luzDir2 = new DirectionalLight(0x93f2f2, 0.4);
        luzDir2.position.set(-3, -2, 4);
        scene.add(luzDir2);

        function animar() {
            requestAnimationFrame(animar);
            if (rotacion) grupo.rotation.y += 0.008;
            renderer.render(scene, camera);
        }
        animar();

        const obs = new ResizeObserver(() => {
            const w = el.clientWidth;
            const h = el.clientHeight;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        });
        obs.observe(el);

        return () => {
            obs.disconnect();
            renderer.dispose();
            if (el.contains(renderer.domElement)) el.removeChild(renderer.domElement);
        };
    });
}

export function crearEscenaJaw(el, color = '#004d4d', rotacion = true) {
    import('three').then(({ Scene, PerspectiveCamera, WebGLRenderer, BoxGeometry, CylinderGeometry, SphereGeometry, TorusGeometry, MeshPhysicalMaterial, Mesh, Group, AmbientLight, DirectionalLight }) => {
        if (!el) return;

        const scene = new Scene();
        const camera = new PerspectiveCamera(30, el.clientWidth / el.clientHeight, 0.1, 100);
        camera.position.set(0, 1, 7);

        const renderer = new WebGLRenderer({ antialias: true, alpha: true });
        renderer.setSize(el.clientWidth, el.clientHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.toneMapping = 3;
        renderer.toneMappingExposure = 1;
        el.appendChild(renderer.domElement);

        const mat = new MeshPhysicalMaterial({
            color: new (require('three').Color)(color),
            metalness: 0.1,
            roughness: 0.3,
            clearcoat: 0.3,
            transparent: true,
            opacity: 0.85,
        });

        const grupo = new Group();

        // Arco dental (toroide)
        const arco = new Mesh(new TorusGeometry(1.8, 0.12, 16, 48, Math.PI), mat);
        arco.rotation.x = Math.PI / 2;
        arco.rotation.z = Math.PI;
        arco.position.y = 0.2;
        grupo.add(arco);

        // Dientes (cilindros pequenos)
        for (let i = 0; i < 8; i++) {
            const ang = (i / 7) * Math.PI - Math.PI / 2;
            const diente = new Mesh(new CylinderGeometry(0.08, 0.06, 0.2, 8), mat);
            diente.position.set(Math.cos(ang) * 1.7, 0.4, Math.sin(ang) * 0.6);
            diente.rotation.x = 0.2;
            grupo.add(diente);
        }

        scene.add(grupo);

        const luzAmb = new AmbientLight(0xffffff, 0.5);
        scene.add(luzAmb);
        const luzDir = new DirectionalLight(0xffffff, 1);
        luzDir.position.set(4, 6, 4);
        scene.add(luzDir);

        function animar() {
            requestAnimationFrame(animar);
            if (rotacion) grupo.rotation.y += 0.005;
            renderer.render(scene, camera);
        }
        animar();

        const obs = new ResizeObserver(() => {
            const w = el.clientWidth;
            const h = el.clientHeight;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        });
        obs.observe(el);

        return () => {
            obs.disconnect();
            renderer.dispose();
            if (el.contains(renderer.domElement)) el.removeChild(renderer.domElement);
        };
    });
}
