/* ================================================================
   PLB/KEPABEANAN — 3D LIVE YARD DIGITAL TWIN (THREE.JS ENGINE)
   ================================================================
   Master Plan Integrated Customs Logistics & Port Terminal:
   - 60–144 FPS High-Performance Cached Material & Single-Mesh Engine
   - Zero-Lag Procedural Corrugated Containers (AlignX / AlignZ)
   - Realistic Prime-Mover Semi-Trailer Trucks (Centered Origin, 10 Wheels)
   - Filleted-Corner Smooth Path Engine (Linear + Circular Arcs, Delta-Time)
   - Sleek Container Vessel (MV Meratus) with East-West Container Bays
   - Realistic Truss/Gantry STS 01 & STS 02 Cranes + RTG 01–06 Yard Cranes
   - Dual Customs Gate (Gate In at X=-32.5, Gate Out at X=+32.5)
   ================================================================ */

class Sim3D {
  constructor(canvasId) {
    this.canvasId = canvasId || "canvas3d-container";
    this.container = null;
    this.canvas = null;
    this.initialized = false;

    this.scene = null;
    this.camera = null;
    this.renderer = null;
    this.controls = null;
    this.animationId = null;
    this.clock = new THREE.Clock();

    // State & Compatibility Properties for app.js / tab_simulasi.php
    this.cameraPreset = "PERSPECTIVE";
    this.timeOfDay = "DAY";
    this.audioMuted = false;
    this.audioCtx = null;
    this.gateAngleCurrent = 0;
    this.gateOutAngleCurrent = 0;
    this.driveMode = false;
    this.weaponEquipped = false;
    this.activePromptTarget = null;
    this.containerUnloadAnimating = false;
    this.driveTruckSpawn = { x: -32.0, z: -36.0 };

    // Shared Geometry & Material Cache (Eliminates GPU lag & draw call explosion)
    this.sharedGeos = {};
    this.sharedMats = {};
    this.containerMatCache = new Map();
    this.corrugationBumpTex = null;

    // Lighting references
    this.ambientLight = null;
    this.hemiLight = null;
    this.dirLight = null;
    this.yardLights = [];
    this.lampMeshes = [];

    // Primary Dynamic Entities
    this.truck = null;
    this.truckWheels = [];
    this.truckHeadlights = [];
    this.containerMesh = null;
    this.esealMesh = null;
    this.esealGlow = null;

    // External Highway / Outbound Truck
    this.extTruck = null;
    this.externalTruckGroup = null;
    this.extTruckWheels = [];
    this.extTruckContainer = null;
    this.extTruckEseal = null;

    // Ambient Highway Traffic (Eastbound & Westbound)
    this.highwayTrucks = [];

    // Cranes & Heavy Equipment
    this.quayCrane = null;
    this.quayCrane2 = null;
    this.quayContainerMesh = null;
    this.yardRtg = null; // RTG 02 (Active Inbound Block A)
    this.yardRtg2 = null; // RTG 05 (Active Outbound Block B)
    this.yardTargetContainer = null;
    this.allRtgs = [];
    this.reachStacker = null;

    // Warehouse Doors
    this.whLargeDoor = null;
    this.whSmallDoor = null;

    // Gate & Security Elements
    this.rfidGate = null;
    this.rfidBeams = [];
    this.scanRing = null;
    this.barrierArm = null;
    this.outboundBarrierArm = null;
    this.trafficRedMat = null;
    this.trafficGreenMat = null;
    this.tamperAlarmLight = null;
    this.tamperAlarmActive = false;

    // Container Vessel & Ocean
    this.shipGroup = null;
    this.shipDeckContainers = [];
    this.shipTargetContainer = null;
    this.waterMesh = null;
    this.buoys = [];

    // Scenario State
    this.scenarioBrand = "MAERSK";
    this.scenarioColor = 0x0284c7;
    this.yardBlockAContainers = [];
    this.yardBlockBContainers = [];

    // Smooth Filleted Route State (Internal Truck)
    this.routeCurve = null;
    this.routeProgress = 0;
    this.routeSpeed = 0.0024;
    this.isMoving = false;
    this.onRouteComplete = null;

    // Smooth Filleted Route State (External Truck)
    this.extRouteCurve = null;
    this.extRouteProgress = 0;
    this.extRouteSpeed = 0.0026;
    this.isExtMoving = false;
    this.onExtRouteComplete = null;

    // Active Timed Sequence Animations (Crane / Ship / Doors)
    this.activeAnimations = [];
    this.isPaused = false;
    this.simSpeed = 1.0;

    // Raycaster & 3D Tooltip
    this.raycaster = new THREE.Raycaster();
    this.mouse = new THREE.Vector2();
    this.interactables = [];

    // Cinematic Camera Director & Collision Avoidance
    this.autoFollowEnabled = true;
    this.manualCameraPaused = false;
    this.cameraFollowTarget = null;
    this.cameraTransition = null;
    this.cameraFollowOffset = new THREE.Vector3(-12, 16, 22);
    this.buildingColliders = [];

    // Barrier Stop-Line Waiters (>= 80% open threshold)
    this.barrierWaiters = [];

    // Articulated 3D Inspector Stickman, Jointech JT701 Interactive Click & Sparks
    this.stickmanGroup = null;
    this.stickmanParts = null;
    this.stickmanAnim = null;
    this.sparkParticles = [];
    this.esealClickTargets = [];
    this.awaitingEsealUserClick = false;
    this._jt701Texture = null;
    this._customsDocTexture = null;
    this._pendingTimeouts = new Set();
    this._transientMeshes = [];
  }

  _scheduleTimeout(fn, ms) {
    const id = setTimeout(() => {
      this._pendingTimeouts.delete(id);
      if (typeof fn === "function") fn();
    }, ms);
    this._pendingTimeouts.add(id);
    return id;
  }

  _trackTransientMesh(mesh) {
    if (mesh) this._transientMeshes.push(mesh);
    return mesh;
  }

  _untrackTransientMesh(mesh) {
    if (!mesh) return;
    if (this.scene) this.scene.remove(mesh);
    const idx = this._transientMeshes.indexOf(mesh);
    if (idx !== -1) this._transientMeshes.splice(idx, 1);
  }

  resetSceneToStandby() {
    this.clearActiveAnimations();
    this.setScanning(false);
    this.triggerGate01TamperAlarm(false);
    this.setBarrierGateOpen(false);
    this.setOutboundBarrierOpen(false);
    this.setGate01TrafficLight("RED");

    this.inTransitContainerNo = null;
    if (this.yardPlacedContainerA) this.yardPlacedContainerA.visible = false;
    if (this.yardPlacedContainerB) this.yardPlacedContainerB.visible = false;
    if (this.shipTargetContainer) this.shipTargetContainer.visible = true;

    const dbData = (typeof window !== "undefined" && window.INITIAL_DB_DATA) ? window.INITIAL_DB_DATA : null;
    const hasLoadedVesselCargo = Boolean(dbData && (dbData.vesselSlots || []).some((v) => v.container_no && v.slot_status !== "EMPTY"));
    const queuedInboundCount = dbData ? (dbData.inboundManifest || []).filter((i) => Number(i.current_stage || 0) <= 0).length : 0;
    const keepBerthed = hasLoadedVesselCargo || queuedInboundCount > 0;
    if (this.shipGroup) {
      this.shipGroup.position.set(keepBerthed ? 0 : -54, -0.5, -62.0);
    }

    // Ensure all crane containers are hidden & spreaders retracted on standby reset (all 6 RTGs + 2 STS)
    [this.quayCrane, this.quayCrane2].forEach((qc) => {
      if (!qc) return;
      if (qc.container) qc.container.visible = false;
      if (qc.trolley) qc.trolley.position.z = -0.5;
      if (qc.spreader) qc.spreader.position.y = -6.5;
      if (qc.cables) qc.cables.scale.y = 6.0;
    });
    (this.allRtgs || [this.yardRtg, this.yardRtg2]).forEach((rtg) => {
      if (!rtg) return;
      if (rtg.container) rtg.container.visible = false;
      if (rtg.spreader) rtg.spreader.position.y = -3.8;
      if (rtg.cables) rtg.cables.scale.y = 3.4;
    });

    if (dbData) {
      this.syncYardFromDatabase(dbData.yardSlots || [], dbData.containers || [], null);
      this.syncVesselFromDatabase(dbData.vesselSlots || [], dbData.containers || []);
      this.syncInboundDeckFromDatabase(queuedInboundCount);
    }

    if (this.extTruck) {
      this.extTruck.visible = false;
      this.extTruck.position.set(32.5, 0.2, 54.0);
      this.extTruck.rotation.y = Math.PI;
    }
    this.setTruckPosition(-32.0, 0, -36.0, -Math.PI / 2);
    this.setContainerLoaded(false, "MECHANICAL");
    this.setCameraFollow(null);
    this.setCameraPreset("PERSPECTIVE", false);
  }

  init() {
    if (this.initialized) {
      this.onResize();
      return;
    }

    this.container =
      document.getElementById(this.canvasId) ||
      document.getElementById("canvas3d-container") ||
      document.getElementById("sim3d-canvas");
    if (!this.container) return;

    this.initialized = true;
    const w = this.container.clientWidth || window.innerWidth || 1280;
    const h = this.container.clientHeight || window.innerHeight || 720;

    // 1. Scene
    this.scene = new THREE.Scene();
    this.scene.background = new THREE.Color(0x0c4a6e);
    this.scene.fog = new THREE.FogExp2(0x0c4a6e, 0.0008);

    // 2. Camera (Centered in visible viewport between left sidebar and right dock)
    this.camera = new THREE.PerspectiveCamera(40, w / h, 0.8, 1200);
    this.camera.position.set(15, 166, 192);

    // 3. WebGL Renderer (High-Performance configuration)
    if (this.container.tagName === "CANVAS") {
      this.canvas = this.container;
      this.renderer = new THREE.WebGLRenderer({
        canvas: this.canvas,
        antialias: true,
        powerPreference: "high-performance"
      });
    } else {
      this.renderer = new THREE.WebGLRenderer({
        antialias: true,
        powerPreference: "high-performance"
      });
      this.canvas = this.renderer.domElement;
      this.canvas.style.width = "100%";
      this.canvas.style.height = "100%";
      this.canvas.style.display = "block";
      this.container.innerHTML = "";
      this.container.appendChild(this.canvas);
    }

    this.renderer.setSize(w, h);
    this.renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.25));
    this.renderer.shadowMap.enabled = true;
    this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    this.renderer.outputEncoding = THREE.sRGBEncoding;
    this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
    this.renderer.toneMappingExposure = 0.94;

    // 4. OrbitControls
    if (typeof THREE.OrbitControls !== "undefined") {
      this.controls = new THREE.OrbitControls(this.camera, this.renderer.domElement);
      this.controls.enableDamping = true;
      this.controls.dampingFactor = 0.07;
      this.controls.maxPolarAngle = Math.PI / 2 - 0.02;
      this.controls.minDistance = 2.4;
      this.controls.maxDistance = 420;
      this.controls.target.set(15, 0, -1);
      this.controls.update();

      // Pause auto-follow gracefully when user manually orbits/drags mouse
      this.controls.addEventListener("start", () => {
        if (this.autoFollowEnabled && (this.cameraFollowTarget || this.cameraTransition || this.cameraPreset === "TRUCK" || this.stickmanAnim)) {
          this.manualCameraPaused = true;
          this.cameraTransition = null;
          this.syncAutoCamHudButtons();
        }
      });
    }

    // 5. Build Shared Assets & World
    this.initSharedAssets();
    this.setupLighting();
    this.buildEnvironment();
    this.buildQuayAndVessel();
    this.buildYardBlocksAndRTGs();
    this.buildCustomsAndAdminZones();
    this.buildGatesAndPerimeter();
    this.buildTruck();
    this.buildExternalTruck();
    this.buildAmbientHighwayTraffic();
    this.setupInteractivity();

    // 5b. Synchronize Real DB Containers & Vessel Deck Slots immediately (0 dummy yard containers!)
    if (typeof window !== "undefined" && window.INITIAL_DB_DATA) {
      this.syncYardFromDatabase(
        window.INITIAL_DB_DATA.yardSlots || [],
        window.INITIAL_DB_DATA.containers || [],
        null
      );
      this.syncVesselFromDatabase(
        window.INITIAL_DB_DATA.vesselSlots || [],
        window.INITIAL_DB_DATA.containers || []
      );
    }

    // 6. Check URL camera preset (e.g. ?cam=map)
    try {
      const urlParams = new URLSearchParams(window.location.search);
      const camPreset = urlParams.get("cam");
      if (camPreset) {
        setTimeout(() => this.setCameraPreset(camPreset.toUpperCase(), true), 100);
      }
    } catch (e) {}

    // 7. Resize Listener + ResizeObserver (prevents canvas cut-off during CSS transitions)
    window.addEventListener("resize", () => this.onResize());
    if (typeof ResizeObserver !== "undefined" && this.container) {
      this._resizeObserver = new ResizeObserver(() => this.onResize());
      this._resizeObserver.observe(this.container);
    }
    setTimeout(() => this.onResize(), 120);
    setTimeout(() => this.onResize(), 350);

    // 8. Start Render Loop
    this.animate();
  }

  /* ==============================================================
     SHARED GEOMETRIES & CACHED PROCEDURAL CONTAINER TEXTURES
     ============================================================== */
  initSharedAssets() {
    const bumpCanvas = document.createElement("canvas");
    bumpCanvas.width = 256;
    bumpCanvas.height = 64;
    const bctx = bumpCanvas.getContext("2d");
    for (let x = 0; x < 256; x += 8) {
      bctx.fillStyle = "#ffffff";
      bctx.fillRect(x, 0, 4, 64);
      bctx.fillStyle = "#64748b";
      bctx.fillRect(x + 4, 0, 4, 64);
    }
    this.corrugationBumpTex = new THREE.CanvasTexture(bumpCanvas);
    this.corrugationBumpTex.wrapS = THREE.RepeatWrapping;
    this.corrugationBumpTex.wrapT = THREE.RepeatWrapping;

    this.sharedMats = {
      darkSteel: new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.45, metalness: 0.65 }),
      midSteel: new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.45, metalness: 0.55 }),
      lightSteel: new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.4, metalness: 0.4 }),
      whiteWall: new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.35, metalness: 0.1 }),
      roofGray: new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.5, metalness: 0.2 }),
      chrome: new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.2, metalness: 0.85 }),
      tireRubber: new THREE.MeshStandardMaterial({ color: 0x111827, roughness: 0.85, metalness: 0.1 }),
      wheelRim: new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.3, metalness: 0.8 }),
      cabinGlass: new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.12, metalness: 0.9 }),
      safetyYellow: new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.35, metalness: 0.25 }),
      craneBlue: new THREE.MeshStandardMaterial({ color: 0x0284c7, roughness: 0.36, metalness: 0.35 }),
      craneTeal: new THREE.MeshStandardMaterial({ color: 0x059669, roughness: 0.36, metalness: 0.35 }),
      concrete: new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.85, metalness: 0.05 }),
      asphalt: new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.88, metalness: 0.05 }),
      asphaltDark: new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.9, metalness: 0.05 }),
      grassGreen: new THREE.MeshStandardMaterial({ color: 0x15803d, roughness: 0.92 }),
      foliageDark: new THREE.MeshStandardMaterial({ color: 0x166534, roughness: 0.85 }),
      foliageLight: new THREE.MeshStandardMaterial({ color: 0x22c55e, roughness: 0.85 }),
      trunkBrown: new THREE.MeshStandardMaterial({ color: 0x451a03, roughness: 0.9 }),
      roadLineWhite: new THREE.MeshBasicMaterial({ color: 0xf8fafc }),
      roadLineYellow: new THREE.MeshBasicMaterial({ color: 0xfacc15 }),
      glowBlue: new THREE.MeshBasicMaterial({ color: 0x38bdf8 }),
      glowGreen: new THREE.MeshBasicMaterial({ color: 0x10b981 }),
      headlightOn: new THREE.MeshBasicMaterial({ color: 0xfef08a }),
      taillightOn: new THREE.MeshBasicMaterial({ color: 0xef4444 })
    };

    const tireGeo = new THREE.CylinderGeometry(0.52, 0.52, 0.36, 16);
    tireGeo.rotateZ(Math.PI / 2);
    const rimGeo = new THREE.CylinderGeometry(0.28, 0.28, 0.38, 12);
    rimGeo.rotateZ(Math.PI / 2);

    this.sharedGeos = {
      tireZ: tireGeo,
      rimZ: rimGeo,
      containerZ: new THREE.BoxGeometry(2.55, 2.68, 11.2),
      containerX: new THREE.BoxGeometry(11.2, 2.68, 2.55),
      treeCrown: new THREE.DodecahedronGeometry(1.75, 1),
      treeTrunk: new THREE.CylinderGeometry(0.22, 0.32, 1.6, 6)
    };
  }

  getContainerMaterialSet(colorHex, brandText, alignX = false) {
    const key = `${colorHex}_${brandText}_${alignX ? "X" : "Z"}`;
    if (this.containerMatCache.has(key)) {
      return this.containerMatCache.get(key);
    }

    const baseColor = new THREE.Color(colorHex);
    const hexStr = "#" + baseColor.getHexString();
    const darkHex = "#" + baseColor.clone().multiplyScalar(0.72).getHexString();
    const lightHex = "#" + baseColor.clone().lerp(new THREE.Color(0xffffff), 0.18).getHexString();

    const sideCanvas = document.createElement("canvas");
    sideCanvas.width = 512;
    sideCanvas.height = 128;
    const sctx = sideCanvas.getContext("2d");

    sctx.fillStyle = hexStr;
    sctx.fillRect(0, 0, 512, 128);

    for (let x = 20; x < 492; x += 12) {
      sctx.fillStyle = darkHex;
      sctx.fillRect(x, 10, 4, 108);
      sctx.fillStyle = lightHex;
      sctx.fillRect(x + 4, 10, 3, 108);
    }

    sctx.fillStyle = darkHex;
    sctx.fillRect(0, 0, 512, 10);
    sctx.fillRect(0, 118, 512, 10);
    sctx.fillRect(0, 0, 18, 128);
    sctx.fillRect(494, 0, 18, 128);

    if (brandText) {
      sctx.fillStyle = "rgba(15, 23, 42, 0.26)";
      sctx.fillRect(110, 34, 292, 54);
      sctx.fillStyle = "#ffffff";
      sctx.font = "900 36px Inter, Arial, sans-serif";
      sctx.textAlign = "center";
      sctx.textBaseline = "middle";
      sctx.fillText(brandText, 256, 62);
    }

    const sideTex = new THREE.CanvasTexture(sideCanvas);
    sideTex.anisotropy = 4;

    const endCanvas = document.createElement("canvas");
    endCanvas.width = 128;
    endCanvas.height = 128;
    const ectx = endCanvas.getContext("2d");
    ectx.fillStyle = darkHex;
    ectx.fillRect(0, 0, 128, 128);
    ectx.fillStyle = hexStr;
    ectx.fillRect(10, 10, 52, 108);
    ectx.fillRect(66, 10, 52, 108);
    ectx.fillStyle = "#cbd5e1";
    ectx.fillRect(24, 8, 4, 112);
    ectx.fillRect(46, 8, 4, 112);
    ectx.fillRect(78, 8, 4, 112);
    ectx.fillRect(100, 8, 4, 112);

    const endTex = new THREE.CanvasTexture(endCanvas);

    const roofMat = new THREE.MeshStandardMaterial({
      color: baseColor,
      roughness: 0.48,
      metalness: 0.25,
      bumpMap: this.corrugationBumpTex,
      bumpScale: 0.015
    });
    const sideMat = new THREE.MeshStandardMaterial({ map: sideTex, roughness: 0.42, metalness: 0.22 });
    const endMat = new THREE.MeshStandardMaterial({ map: endTex, roughness: 0.48, metalness: 0.28 });
    const bottomMat = this.sharedMats.darkSteel;

    const matArray = alignX
      ? [endMat, endMat, roofMat, bottomMat, sideMat, sideMat]
      : [sideMat, sideMat, roofMat, bottomMat, endMat, endMat];

    this.containerMatCache.set(key, matArray);
    return matArray;
  }

  createContainerMesh(colorHex = 0x0284c7, brandText = "MAERSK", alignX = false) {
    const geo = alignX ? this.sharedGeos.containerX : this.sharedGeos.containerZ;
    const mats = this.getContainerMaterialSet(colorHex, brandText, alignX);
    const mesh = new THREE.Mesh(geo, mats);
    mesh.castShadow = true;
    mesh.receiveShadow = true;
    return mesh;
  }

  /* ==============================================================
     SMOOTH FILLETED PATH ENGINE
     ============================================================== */
  buildSmoothFilletCurve(waypoints, cornerRadius = 8.0, allowCompact = false) {
    if (!waypoints || waypoints.length < 2) return null;
    const pts = waypoints.map((p) => new THREE.Vector3(p.x, p.y || 0, p.z));
    if (pts.length === 2) {
      return new THREE.LineCurve3(pts[0], pts[1]);
    }

    const rNum = Number(cornerRadius) || 8.0;
    const minCornerR = allowCompact ? Math.max(0.5, rNum) : Math.max(8.0, rNum);
    const path = new THREE.CurvePath();
    let currentStart = pts[0].clone();

    for (let i = 1; i < pts.length - 1; i++) {
      const pPrev = currentStart;
      const pCorner = pts[i];
      const pNext = pts[i + 1];

      const vIn = new THREE.Vector3().subVectors(pCorner, pPrev);
      const vOut = new THREE.Vector3().subVectors(pNext, pCorner);
      const lenIn = vIn.length();
      const lenOut = vOut.length();

      if (lenIn < 0.2 || lenOut < 0.2) continue;

      const dirIn = vIn.clone().normalize();
      const dirOut = vOut.clone().normalize();
      const dot = dirIn.dot(dirOut);

      if (dot > 0.995) {
        path.add(new THREE.LineCurve3(pPrev.clone(), pCorner.clone()));
        currentStart = pCorner.clone();
        continue;
      }

      // Enforce R >= 8.0 fillet curves where leg lengths allow, preserving safe straight entry on final gate stops
      const isFinalLeg = (i === pts.length - 2);
      const maxOutCut = isFinalLeg ? lenOut * 0.72 : lenOut * 0.45;
      const cutDist = Math.min(minCornerR, lenIn * 0.48, maxOutCut);
      const arcStart = pCorner.clone().addScaledVector(dirIn, -cutDist);
      const arcEnd = pCorner.clone().addScaledVector(dirOut, cutDist);

      if (pPrev.distanceTo(arcStart) > 0.05) {
        path.add(new THREE.LineCurve3(pPrev.clone(), arcStart));
      }
      path.add(new THREE.QuadraticBezierCurve3(arcStart, pCorner.clone(), arcEnd));
      currentStart = arcEnd;
    }

    const lastPt = pts[pts.length - 1];
    if (currentStart.distanceTo(lastPt) > 0.05) {
      path.add(new THREE.LineCurve3(currentStart, lastPt));
    }
    return path;
  }

  lerpAngle(current, target, factor) {
    let diff = target - current;
    while (diff < -Math.PI) diff += Math.PI * 2;
    while (diff > Math.PI) diff -= Math.PI * 2;
    return current + diff * Math.min(1, factor);
  }

  /* ==============================================================
     LIGHTING & MASTER PLAN ENVIRONMENT (MATCHING REFERENCE IMAGES 1 & 2)
     ============================================================== */
  setupLighting() {
    this.ambientLight = new THREE.AmbientLight(0xffffff, 0.48);
    this.scene.add(this.ambientLight);

    this.hemiLight = new THREE.HemisphereLight(0xe0f2fe, 0x1e293b, 0.35);
    this.hemiLight.position.set(0, 140, 0);
    this.scene.add(this.hemiLight);

    this.dirLight = new THREE.DirectionalLight(0xfffbeb, 1.02);
    this.dirLight.position.set(75, 145, 85);
    this.dirLight.castShadow = true;
    this.dirLight.shadow.mapSize.width = 1024;
    this.dirLight.shadow.mapSize.height = 1024;
    this.dirLight.shadow.camera.near = 10;
    this.dirLight.shadow.camera.far = 380;
    const d = 135;
    this.dirLight.shadow.camera.left = -d;
    this.dirLight.shadow.camera.right = d;
    this.dirLight.shadow.camera.top = d;
    this.dirLight.shadow.camera.bottom = -d;
    this.dirLight.shadow.bias = -0.0005;
    this.scene.add(this.dirLight);
  }

  buildEnvironment() {
    // 1. Deep Ocean Surround
    const oceanGeo = new THREE.PlaneGeometry(900, 900);
    const oceanMat = new THREE.MeshStandardMaterial({
      color: 0x0369a1,
      roughness: 0.24,
      metalness: 0.6
    });
    this.waterMesh = new THREE.Mesh(oceanGeo, oceanMat);
    this.waterMesh.rotation.x = -Math.PI / 2;
    this.waterMesh.position.set(0, -1.2, 0);
    this.waterMesh.receiveShadow = true;
    this.scene.add(this.waterMesh);

    this.createGroundText(-88, -74, "LAUT", 18, 4.2, "#e0f2fe");

    // 2. Port Reclamation Island Base & Green Landscaped Perimeter (X: -102 to +102, Z: -38 to +76)
    const islandFoundation = new THREE.Mesh(
      new THREE.BoxGeometry(206, 1.6, 114),
      this.sharedMats.concrete
    );
    islandFoundation.position.set(0, -0.65, 19.0);
    islandFoundation.receiveShadow = true;
    this.scene.add(islandFoundation);

    // Green Grass Perimeter Belt around West, East, and South Highway Edge
    const grassBelt = new THREE.Mesh(
      new THREE.BoxGeometry(202, 0.16, 110),
      this.sharedMats.grassGreen
    );
    grassBelt.position.set(0, 0.02, 19.0);
    grassBelt.receiveShadow = true;
    this.scene.add(grassBelt);

    // 3. Main Terminal Paved Apron (X: -94 to +94, Z: -38 to +53)
    const mainApron = new THREE.Mesh(
      new THREE.BoxGeometry(188, 0.22, 91),
      this.sharedMats.asphalt
    );
    mainApron.position.set(0, 0.08, 7.5);
    mainApron.receiveShadow = true;
    this.scene.add(mainApron);

    // 4. North Quayside Pier (DERMAGA: X: -88 to +88, Z: -45 to -38)
    const quayPier = new THREE.Mesh(
      new THREE.BoxGeometry(176, 1.85, 9.0),
      new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.8 })
    );
    quayPier.position.set(0, -0.5, -41.5);
    quayPier.receiveShadow = true;
    this.scene.add(quayPier);

    // Yellow Quay Safety Line along Z = -45.5
    const quayYellowLine = new THREE.Mesh(
      new THREE.PlaneGeometry(175, 0.55),
      this.sharedMats.roadLineYellow
    );
    quayYellowLine.rotation.x = -Math.PI / 2;
    quayYellowLine.position.set(0, 0.45, -45.5);
    this.scene.add(quayYellowLine);

    this.createGroundBadge(0, -42.0, "DERMAGA", 18, 2.6, "#1e293b", "#f8fafc");

    // 5. Internal Road Network & Markings
    this.createRoadCorridor(0, -36.0, 180, 7.6, true);
    this.createGroundBadge(0, -36.0, "←  JALAN TRANSIT INTERNAL  →", 36, 2.5, "#0f172a", "#f8fafc");

    // Central Spine Road (X = 0, Z = -32 to +32)
    this.createRoadCorridor(0, 0.0, 8.5, 64.0, false);

    // West Ring Road (X = -69.5, Z = -36 to +49) & East Ring Road (X = +69.5, Z = -36 to +49)
    this.createRoadCorridor(-69.5, 6.5, 8.0, 86.0, false);
    this.createRoadCorridor(69.5, 6.5, 8.0, 86.0, false);

    // Gate In (X = -32.5) & Gate Out (X = +32.5) Paved Apron Connectors (Z = +28 to +63.5 through fence gaps)
    this.createRoadCorridor(-32.5, 45.5, 11.0, 36.0, false);
    this.createRoadCorridor(32.5, 45.5, 11.0, 36.0, false);

    // 6 Paved Yard Transfer Lanes (1 per RTG Crane: RTG-01..RTG-06) connecting Transit (Z=-36) & Collector (Z=+31)
    [-50.6, -38.6, -26.6, 19.4, 31.4, 43.4].forEach((laneX) => {
      this.createRoadCorridor(laneX, -2.5, 3.6, 67.0, false);
    });

    // South Internal Collector Road (Z = +31.0, X = -72.0 to +72.0)
    this.createRoadCorridor(0, 31.0, 148, 7.2, true);

    // South Gate Approach Road (Z = +49.0, X = -72 to +72, inside fence Z = +52.5)
    this.createRoadCorridor(0, 49.0, 148, 7.0, true);

    // 6. JALAN EKSTERNAL / HINTERLAND (Bottom 4-Lane Highway at Z = +63.5)
    const hwyAsphalt = new THREE.Mesh(
      new THREE.BoxGeometry(206, 0.24, 13.5),
      this.sharedMats.asphaltDark
    );
    hwyAsphalt.position.set(0, 0.1, 63.5);
    hwyAsphalt.receiveShadow = true;
    this.scene.add(hwyAsphalt);

    // Highway Dashed Lanes
    for (let hx = -96; hx <= 96; hx += 9) {
      const centerDash = new THREE.Mesh(
        new THREE.PlaneGeometry(4.2, 0.25),
        this.sharedMats.roadLineWhite
      );
      centerDash.rotation.x = -Math.PI / 2;
      centerDash.position.set(hx, 0.24, 63.5);
      this.scene.add(centerDash);
    }

    this.createGroundBadge(0, 63.5, "←  JALAN EKSTERNAL / HINTERLAND  →", 42, 2.7, "#0f172a", "#f8fafc");

    // 7. Perimeter Greenery Trees (West edge X=-98, East edge X=+98, South edge Z=+73)
    for (let tz = -30; tz <= 52; tz += 7.5) {
      this.createTree(-98.0, tz);
      this.createTree(98.0, tz);
    }
    for (let tx = -96; tx <= 96; tx += 7.5) {
      this.createTree(tx, 72.8);
    }

    // 8. High-Mast Floodlights (Placed strictly on islands, never blocking roads)
    const mastCoords = [
      [-65, -39],
      [65, -39],
      [-65, 34],
      [65, 34],
      [-5, 35],
      [5, 35]
    ];
    mastCoords.forEach(([mx, mz]) => this.createHighMastLight(mx, mz));
  }

  createRoadCorridor(x, z, w, d, isHorizontal) {
    const road = new THREE.Mesh(
      new THREE.PlaneGeometry(w, d),
      this.sharedMats.asphaltDark
    );
    road.rotation.x = -Math.PI / 2;
    road.position.set(x, 0.2, z);
    road.receiveShadow = true;
    this.scene.add(road);

    if (isHorizontal) {
      for (let rx = x - w / 2 + 6; rx < x + w / 2 - 6; rx += 8.5) {
        const dash = new THREE.Mesh(
          new THREE.PlaneGeometry(3.5, 0.2),
          this.sharedMats.roadLineWhite
        );
        dash.rotation.x = -Math.PI / 2;
        dash.position.set(rx, 0.215, z);
        this.scene.add(dash);
      }
    } else {
      for (let rz = z - d / 2 + 6; rz < z + d / 2 - 6; rz += 8.5) {
        const dash = new THREE.Mesh(
          new THREE.PlaneGeometry(0.2, 3.5),
          this.sharedMats.roadLineWhite
        );
        dash.rotation.x = -Math.PI / 2;
        dash.position.set(x, 0.215, rz);
        this.scene.add(dash);
      }
    }
  }

  createGroundText(x, z, text, w = 22, h = 3.2, color = "#ffffff") {
    const canvas = document.createElement("canvas");
    canvas.width = 512;
    canvas.height = 96;
    const ctx = canvas.getContext("2d");
    ctx.fillStyle = color;
    ctx.font = "900 42px Inter, Arial, sans-serif";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText(text, 256, 48);

    const tex = new THREE.CanvasTexture(canvas);
    const mesh = new THREE.Mesh(
      new THREE.PlaneGeometry(w, h),
      new THREE.MeshBasicMaterial({ map: tex, transparent: true, depthWrite: false })
    );
    mesh.rotation.x = -Math.PI / 2;
    mesh.position.set(x, 0.24, z);
    this.scene.add(mesh);
  }

  /**
   * Creates a clean flat ground pill badge (like "STS 01", "DERMAGA", "JALAN TRANSIT INTERNAL" in Reference Image 1 & 2).
   */
  createGroundBadge(x, z, text, w = 14, h = 2.6, bgHex = "#0f172a", textHex = "#ffffff", borderHex = "#38bdf8", yPos = 0.25) {
    const canvas = document.createElement("canvas");
    canvas.width = 512;
    canvas.height = 96;
    const ctx = canvas.getContext("2d");

    ctx.fillStyle = bgHex;
    ctx.beginPath();
    ctx.roundRect(6, 6, 500, 84, 24);
    ctx.fill();

    ctx.strokeStyle = borderHex;
    ctx.lineWidth = 5;
    ctx.stroke();

    ctx.fillStyle = textHex;
    ctx.font = "900 32px Inter, Arial, sans-serif";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText(text, 256, 48);

    const tex = new THREE.CanvasTexture(canvas);
    const mesh = new THREE.Mesh(
      new THREE.PlaneGeometry(w, h),
      new THREE.MeshBasicMaterial({ map: tex, transparent: true })
    );
    mesh.rotation.x = -Math.PI / 2;
    mesh.position.set(x, yPos, z);
    this.scene.add(mesh);
    return mesh;
  }

  createSignboardMesh(text, subText, width = 10, height = 2.2, bgHex = "#0f172a", borderHex = "#38bdf8") {
    const canvas = document.createElement("canvas");
    canvas.width = 512;
    canvas.height = 128;
    const ctx = canvas.getContext("2d");

    ctx.fillStyle = bgHex;
    ctx.fillRect(0, 0, 512, 128);
    ctx.strokeStyle = borderHex;
    ctx.lineWidth = 8;
    ctx.strokeRect(4, 4, 504, 120);

    ctx.fillStyle = "#ffffff";
    ctx.font = "900 36px Inter, Arial, sans-serif";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText(text, 256, subText ? 46 : 64);

    if (subText) {
      ctx.fillStyle = borderHex;
      ctx.font = "bold 22px Inter, Arial, sans-serif";
      ctx.fillText(subText, 256, 90);
    }

    const tex = new THREE.CanvasTexture(canvas);
    const faceMat = new THREE.MeshBasicMaterial({ map: tex });
    const frameMat = this.sharedMats.darkSteel;
    return new THREE.Mesh(
      new THREE.BoxGeometry(width, height, 0.25),
      [frameMat, frameMat, frameMat, frameMat, faceMat, faceMat]
    );
  }

  createTree(x, z) {
    const group = new THREE.Group();
    group.position.set(x, 0.1, z);

    const trunk = new THREE.Mesh(this.sharedGeos.treeTrunk, this.sharedMats.trunkBrown);
    trunk.position.y = 0.8;
    group.add(trunk);

    const crownMat = (Math.abs(Math.round(x + z)) % 2 === 0)
      ? this.sharedMats.foliageDark
      : this.sharedMats.foliageLight;
    const crown = new THREE.Mesh(this.sharedGeos.treeCrown, crownMat);
    crown.position.y = 2.3;
    crown.castShadow = true;
    group.add(crown);

    this.scene.add(group);
  }

  createHighMastLight(x, z) {
    const ptLight = new THREE.PointLight(0xfef08a, 0, 78, 1.6);
    ptLight.position.set(x, 22, z);
    this.scene.add(ptLight);
    this.yardLights.push(ptLight);
  }

  /* ==============================================================
     OCEAN, CONTAINER SHIP (MV MERATUS) & STS GANTRY CRANES
     ============================================================== */
  buildQuayAndVessel() {
    // 1. Container Ship "MV MERATUS NUSANTARA" (Aligned East-West along X at Z = -62.0 so deck row rz=+5.4 sits at world Z=-56.6 under STS trolley)
    // Matches Reference Image 1 & 2: White bridge superstructure at West Stern (X = -42), Pointed Bow at East (X = +56)
    this.shipGroup = new THREE.Group();
    this.shipGroup.position.set(0, -0.5, -62.0);

    const hullShape = new THREE.Shape();
    hullShape.moveTo(-48, -8.5);
    hullShape.lineTo(35, -8.5);
    hullShape.quadraticCurveTo(48, -7.8, 57, 0);
    hullShape.quadraticCurveTo(48, 7.8, 35, 8.5);
    hullShape.lineTo(-48, 8.5);
    hullShape.lineTo(-50, 6.2);
    hullShape.lineTo(-50, -6.2);
    hullShape.closePath();

    const lowerHullGeo = new THREE.ExtrudeGeometry(hullShape, {
      depth: 3.0,
      bevelEnabled: false
    });
    lowerHullGeo.rotateX(-Math.PI / 2);
    const lowerHull = new THREE.Mesh(
      lowerHullGeo,
      new THREE.MeshStandardMaterial({ color: 0x991b1b, roughness: 0.55 })
    );
    lowerHull.position.y = -1.1;
    this.shipGroup.add(lowerHull);

    const upperHullGeo = new THREE.ExtrudeGeometry(hullShape, {
      depth: 4.6,
      bevelEnabled: true,
      bevelThickness: 0.3,
      bevelSize: 0.3,
      bevelSegments: 2
    });
    upperHullGeo.rotateX(-Math.PI / 2);
    const upperHull = new THREE.Mesh(
      upperHullGeo,
      new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.42, metalness: 0.35 })
    );
    upperHull.position.y = 1.9;
    upperHull.castShadow = true;
    upperHull.receiveShadow = true;
    this.shipGroup.add(upperHull);

    // Rust-Red / Coaming Main Weather Deck (Like Reference Image 1 & 2)
    const deckMesh = new THREE.Mesh(
      new THREE.BoxGeometry(92, 0.4, 15.6),
      new THREE.MeshStandardMaterial({ color: 0x7c2d12, roughness: 0.75 })
    );
    deckMesh.position.set(-2, 6.65, 0);
    this.shipGroup.add(deckMesh);

    // White Forecastle Bow Deck at East Tip (+X)
    const bowDeck = new THREE.Mesh(
      new THREE.CylinderGeometry(0.5, 7.2, 11.5, 3),
      this.sharedMats.whiteWall
    );
    bowDeck.rotation.z = -Math.PI / 2;
    bowDeck.rotation.x = Math.PI / 2;
    bowDeck.position.set(48.5, 6.7, 0);
    this.shipGroup.add(bowDeck);

    // Superstructure Bridge & Crew Quarters at Stern (West X = -41)
    const bridgeGroup = new THREE.Group();
    bridgeGroup.position.set(-41, 6.8, 0);

    const bridgeBase = new THREE.Mesh(
      new THREE.BoxGeometry(10.0, 9.2, 13.6),
      this.sharedMats.whiteWall
    );
    bridgeBase.position.y = 4.6;
    bridgeBase.castShadow = true;
    bridgeGroup.add(bridgeBase);

    const navDeck = new THREE.Mesh(
      new THREE.BoxGeometry(7.8, 3.0, 16.2),
      this.sharedMats.whiteWall
    );
    navDeck.position.set(1.0, 10.6, 0);
    bridgeGroup.add(navDeck);

    const bridgeGlass = new THREE.Mesh(
      new THREE.BoxGeometry(8.1, 1.3, 16.4),
      this.sharedMats.cabinGlass
    );
    bridgeGlass.position.set(1.1, 10.9, 0);
    bridgeGroup.add(bridgeGlass);

    const funnel = new THREE.Mesh(
      new THREE.BoxGeometry(4.0, 4.8, 3.4),
      new THREE.MeshStandardMaterial({ color: 0xea580c, roughness: 0.4 })
    );
    funnel.position.set(-2.0, 13.6, 0);
    bridgeGroup.add(funnel);

    this.shipGroup.add(bridgeGroup);

    // Ship Deck Containers — PROPERLY ALIGNED EAST-WEST (`alignX = true`: 11.2m along X, 2.55m along Z)
    // Bays 0..3 (West/Center) hold realistic incoming cargo (Bay 0 at X=-32.0 aligned with STS 01 for Inbound).
    // Bays 4..5 (East: BAY1-S1..S4 at X=+19.2, BAY2-S1..S4 at X=+32.0) are kept VISUALLY EMPTY for Outbound loading (zero clipping!).
    this.shipDeckContainers = [];
    this.shipOutboundBayMeshes = new Map();
    const shipBaysX = [-32.0, -19.2, -6.4, 6.4, 19.2, 32.0];
    const shipRowsZ = [-5.4, -1.8, 1.8, 5.4];
    const shipColors = [0x0284c7, 0xdc2626, 0x059669, 0xd97706, 0x2563eb, 0xea580c];
    const shipBrands = ["MAERSK", "CMA CGM", "EVERGREEN", "HAPAG-LLOYD", "ONE", "MSC"];

    shipBaysX.forEach((bx, bIdx) => {
      shipRowsZ.forEach((rz, rIdx) => {
        // Outbound Loading Bays (BAY1 at bIdx=4, BAY2 at bIdx=5): Leave deck visually EMPTY with clean bay markings!
        if (bIdx === 4 || bIdx === 5) {
          const bayCode = `BAY${bIdx - 3}-S${rIdx + 1}`;
          const outlineCanvas = document.createElement("canvas");
          outlineCanvas.width = 256;
          outlineCanvas.height = 64;
          const octx = outlineCanvas.getContext("2d");
          octx.strokeStyle = "rgba(16, 185, 129, 0.85)";
          octx.lineWidth = 4;
          octx.strokeRect(3, 3, 250, 58);
          octx.fillStyle = "rgba(255,255,255,0.85)";
          octx.font = "bold 22px monospace";
          octx.textAlign = "center";
          octx.textBaseline = "middle";
          octx.fillText(bayCode, 128, 32);
          const outlineTex = new THREE.CanvasTexture(outlineCanvas);
          const outlineMesh = new THREE.Mesh(
            new THREE.PlaneGeometry(11.0, 2.5),
            new THREE.MeshBasicMaterial({ map: outlineTex, transparent: true })
          );
          outlineMesh.rotation.x = -Math.PI / 2;
          outlineMesh.position.set(bx, 6.90, rz);
          this.shipGroup.add(outlineMesh);

          const outSlotMesh = this.createContainerMesh(this.scenarioColor, this.scenarioBrand, true);
          outSlotMesh.position.set(bx, 8.2, rz);
          outSlotMesh.visible = false;
          this.shipGroup.add(outSlotMesh);
          this.shipOutboundBayMeshes.set(bayCode, outSlotMesh);

          if (bayCode === "BAY2-S4") {
            this.shipOutboundTargetContainer = outSlotMesh;
          }
          return;
        }

        const tiers = 3;
        for (let t = 0; t < tiers; t++) {
          const isInboundTarget = bIdx === 0 && rIdx === 3 && t === 2;
          const hashIdx = (bIdx * 5 + rIdx * 3 + t * 2) % shipColors.length;
          const col = isInboundTarget ? this.scenarioColor : shipColors[hashIdx];
          const brd = isInboundTarget ? this.scenarioBrand : shipBrands[hashIdx];
          const cMesh = this.createContainerMesh(col, brd, true);
          cMesh.position.set(bx, 8.2 + t * 2.74, rz);
          this.shipGroup.add(cMesh);
          this.shipDeckContainers.push(cMesh);

          if (isInboundTarget) {
            this.shipTargetContainer = cMesh;
          }
        }
      });
    });

    this.registerInteractable(upperHull, {
      title: "MV MERATUS NUSANTARA",
      subtitle: "Mother Vessel • International Container Carrier",
      details: "IMO: 9842108 | Kapasitas: 2,400 TEUs | Status: Sandar Dermaga Utara (Berth 01)"
    });

    this.scene.add(this.shipGroup);

    // 2. STS Gantry Rails along Dermaga (Z = -41.5 and Z = -30.5)
    [-41.5, -30.5].forEach((rz) => {
      const rail = new THREE.Mesh(
        new THREE.BoxGeometry(168, 0.16, 0.35),
        this.sharedMats.midSteel
      );
      rail.position.set(0, 0.42, rz);
      this.scene.add(rail);
    });

    // 3. Two Realistic Ship-to-Shore (STS) Gantry Cranes + Clean Ground Badges
    this.quayCrane = this.createQuayCrane(-32.0, "STS 01");
    this.quayCrane2 = this.createQuayCrane(32.0, "STS 02");
    this.quayContainerMesh = this.quayCrane.container;

    this.createGroundBadge(-43.0, -42.0, "STS 01", 11.5, 2.6, "#0f172a", "#ffffff", "#38bdf8", 0.46);
    this.createGroundBadge(43.0, -42.0, "STS 02", 11.5, 2.6, "#0f172a", "#ffffff", "#38bdf8", 0.46);
  }

  createQuayCrane(xPos, labelText) {
    const craneGroup = new THREE.Group();
    craneGroup.position.set(xPos, 0.2, -35.5);

    const craneMat = this.sharedMats.craneBlue;
    const darkMat = this.sharedMats.darkSteel;
    const yellowMat = this.sharedMats.safetyYellow;

    const legCoords = [
      [-4.6, -5.8],
      [4.6, -5.8],
      [-4.6, 5.8],
      [4.6, 5.8]
    ];

    legCoords.forEach(([lx, lz]) => {
      const bogie = new THREE.Mesh(new THREE.BoxGeometry(2.5, 1.0, 1.3), darkMat);
      bogie.position.set(lx, 0.5, lz);
      craneGroup.add(bogie);

      const bumper = new THREE.Mesh(new THREE.BoxGeometry(2.6, 1.2, 1.4), yellowMat);
      bumper.position.set(lx, 1.4, lz);
      craneGroup.add(bumper);

      const leg = new THREE.Mesh(new THREE.BoxGeometry(1.2, 25.0, 1.2), craneMat);
      leg.position.set(lx, 13.5, lz);
      leg.castShadow = true;
      craneGroup.add(leg);
    });

    [-5.8, 5.8].forEach((lz) => {
      const portalBeam = new THREE.Mesh(new THREE.BoxGeometry(10.6, 1.3, 1.3), craneMat);
      portalBeam.position.set(0, 11.2, lz);
      craneGroup.add(portalBeam);

      const topTie = new THREE.Mesh(new THREE.BoxGeometry(10.6, 1.4, 1.4), craneMat);
      topTie.position.set(0, 25.5, lz);
      craneGroup.add(topTie);
    });

    [-4.6, 4.6].forEach((lx) => {
      const lowerSide = new THREE.Mesh(new THREE.BoxGeometry(1.1, 1.1, 12.8), craneMat);
      lowerSide.position.set(lx, 11.2, 0);
      craneGroup.add(lowerSide);
    });

    // Twin Main Horizontal Post-Panamax Boom Girders (47.0m: spans local Z = -34.0 over Ship S1..S4 to Z = +13.0 Backreach)
    [-3.4, 3.4].forEach((lx) => {
      const boomGirder = new THREE.Mesh(new THREE.BoxGeometry(1.0, 1.5, 47.0), craneMat);
      boomGirder.position.set(lx, 26.8, -10.5);
      boomGirder.castShadow = true;
      craneGroup.add(boomGirder);
    });

    for (let bz = -33; bz <= 12; bz += 5) {
      const brace = new THREE.Mesh(new THREE.BoxGeometry(7.8, 0.5, 0.5), craneMat);
      brace.position.set(0, 26.8, bz);
      craneGroup.add(brace);
    }

    // White Machinery House over Portal (Just like Reference Image 1 & 2!)
    const machHouse = new THREE.Mesh(
      new THREE.BoxGeometry(7.4, 3.6, 7.6),
      this.sharedMats.whiteWall
    );
    machHouse.position.set(0, 29.1, 1.5);
    machHouse.castShadow = true;
    craneGroup.add(machHouse);

    // Open A-Frame Pylon Truss (NO pyramid/cone hats!)
    [-3.8, 3.8].forEach((lx) => {
      const pylonFront = new THREE.Mesh(new THREE.BoxGeometry(0.85, 11.5, 0.85), craneMat);
      pylonFront.position.set(lx, 32.0, -3.2);
      pylonFront.rotation.x = 0.2;
      craneGroup.add(pylonFront);

      const pylonRear = new THREE.Mesh(new THREE.BoxGeometry(0.85, 11.5, 0.85), craneMat);
      pylonRear.position.set(lx, 32.0, 1.8);
      pylonRear.rotation.x = -0.2;
      craneGroup.add(pylonRear);
    });

    const pylonCap = new THREE.Mesh(new THREE.BoxGeometry(8.6, 1.0, 2.0), craneMat);
    pylonCap.position.set(0, 37.5, -0.7);
    craneGroup.add(pylonCap);

    // Forestay & Backstay Cables (Extended forestay supporting 47m Post-Panamax boom tip)
    [-3.4, 3.4].forEach((lx) => {
      const foreLen = Math.hypot(28.0, 10.5);
      const forestay = new THREE.Mesh(new THREE.CylinderGeometry(0.1, 0.1, foreLen, 6), darkMat);
      forestay.position.set(lx, 32.2, -14.7);
      forestay.rotation.x = Math.atan2(28.0, 10.5);
      craneGroup.add(forestay);

      const backLen = Math.hypot(12.0, 10.5);
      const backstay = new THREE.Mesh(new THREE.CylinderGeometry(0.1, 0.1, backLen, 6), darkMat);
      backstay.position.set(lx, 32.2, 5.2);
      backstay.rotation.x = -Math.atan2(12.0, 10.5);
      craneGroup.add(backstay);
    });

    // Moving Trolley Assembly
    const trolleyGroup = new THREE.Group();
    trolleyGroup.position.set(0, 25.8, -0.5);

    const trolleyCar = new THREE.Mesh(new THREE.BoxGeometry(7.2, 1.0, 3.4), yellowMat);
    trolleyGroup.add(trolleyCar);

    const cablesGroup = new THREE.Group();
    cablesGroup.position.set(0, -0.5, 0);
    [-2.6, 2.6].forEach((cx) => {
      [-0.7, 0.7].forEach((cz) => {
        const cable = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.05, 1.0, 6), darkMat);
        cable.position.set(cx, -0.5, cz);
        cablesGroup.add(cable);
      });
    });
    cablesGroup.scale.y = 6.0;
    trolleyGroup.add(cablesGroup);

    const spreaderGroup = new THREE.Group();
    spreaderGroup.position.set(0, -6.5, 0);

    const spreaderBeam = new THREE.Mesh(new THREE.BoxGeometry(11.2, 0.6, 2.55), yellowMat);
    spreaderGroup.add(spreaderBeam);

    const liftedContainer = this.createContainerMesh(this.scenarioColor, this.scenarioBrand, true);
    liftedContainer.position.set(0, -1.65, 0);
    liftedContainer.visible = false;
    spreaderGroup.add(liftedContainer);

    trolleyGroup.add(spreaderGroup);
    craneGroup.add(trolleyGroup);

    this.registerInteractable(machHouse, {
      title: `${labelText} — Port Gantry Crane`,
      subtitle: "Ship-to-Shore (STS) Container Handler",
      details: "Outreach: 39m | Safe Working Load: 65 Ton | Spreader: Twin-Lift 20'/40'"
    });

    this.scene.add(craneGroup);

    return {
      group: craneGroup,
      trolley: trolleyGroup,
      cables: cablesGroup,
      spreader: spreaderGroup,
      container: liftedContainer
    };
  }

  /* ==============================================================
     CONTAINER YARD BLOCKS (BLOK A, BLOK B, BLOK C — 0 DUMMY!) + 6 RTG CRANES
     108 Precision WMS Slots: A1-1..A12-3, B1-1..B6-3, C1-1..C18-3
     ============================================================== */
  buildYardBlocksAndRTGs() {
    this.dbYardMeshes = new Map();       // slot_code -> THREE.Mesh (real containers from MySQL)
    this.yardSlotCoords = new Map();     // slot_code -> {x, y, z, block, lot, tier, rtg}
    this.yardLotHighlights = new Map();  // lot_code  -> THREE.Mesh (neon floor highlight frame)

    // 1. Yard Concrete Pads — 3 Logical Blocks matching WMS & MySQL (ZERO dummy stacks!)
    // BLOK A: Inbound / Impor (RTG-01 & RTG-02)
    this.createYardPad(
      -43.2,
      -2.0,
      28.0,
      54.0,
      "BLOK A",
      "(INBOUND / IMPOR)",
      "#0284c7",
      "#38bdf8",
      22.0,
      5.2
    );
    // BLOK B: Karantina / Hold Bea Cukai (RTG-03)
    this.createYardPad(
      -22.0,
      -2.0,
      13.6,
      54.0,
      "BLOK B",
      "(KARANTINA BC)",
      "#b45309",
      "#f59e0b",
      12.4,
      4.6
    );
    // BLOK C: Outbound / Ekspor (RTG-04, RTG-05, RTG-06)
    this.createYardPad(
      35.0,
      -2.0,
      54.0,
      54.0,
      "BLOK C",
      "(OUTBOUND / EKSPOR)",
      "#065f46",
      "#10b981",
      24.0,
      5.8
    );

    // 2. Build 6 RTG Cranes (RTG 01-02 Blok A, RTG 03 Blok B, RTG 04-06 Blok C)
    const rtgAmberMat = new THREE.MeshStandardMaterial({ color: 0xd97706, roughness: 0.36, metalness: 0.35 });
    const rtgA1 = this.createRTGCrane(-47.0, -1.0, "RTG 01", this.sharedMats.craneBlue, "#0284c7");
    this.yardRtg = this.createRTGCrane(-35.0, -1.0, "RTG 02", this.sharedMats.craneBlue, "#0284c7");
    const rtgB1 = this.createRTGCrane(-23.0, -1.0, "RTG 03", rtgAmberMat, "#d97706");

    const rtgC1 = this.createRTGCrane(23.0, -1.0, "RTG 04", this.sharedMats.craneTeal, "#065f46");
    this.yardRtg2 = this.createRTGCrane(35.0, -1.0, "RTG 05", this.sharedMats.craneTeal, "#065f46");
    const rtgC3 = this.createRTGCrane(47.0, -1.0, "RTG 06", this.sharedMats.craneTeal, "#065f46");

    this.yardTargetContainer = this.yardRtg.container;
    this.allRtgs = [rtgA1, this.yardRtg, rtgB1, rtgC1, this.yardRtg2, rtgC3];
    this.rtgByCode = {
      "RTG-01": rtgA1,
      "RTG-02": this.yardRtg,
      "RTG-03": rtgB1,
      "RTG-04": rtgC1,
      "RTG-05": this.yardRtg2,
      "RTG-06": rtgC3
    };

    // 3. Paint 36 Precision Ground Lot Stencils (A1..A12, B1..B6, C1..C18) — 0 Dummy Containers!
    const bayZs = [-14.0, -1.0, 12.0];
    const laneDefs = [
      { block: "A", rtg: "RTG-01", rtgX: -47.0, lotStart: 1,  accent: "#38bdf8" },
      { block: "A", rtg: "RTG-02", rtgX: -35.0, lotStart: 7,  accent: "#38bdf8" },
      { block: "B", rtg: "RTG-03", rtgX: -23.0, lotStart: 1,  accent: "#f59e0b" },
      { block: "C", rtg: "RTG-04", rtgX:  23.0, lotStart: 1,  accent: "#10b981" },
      { block: "C", rtg: "RTG-05", rtgX:  35.0, lotStart: 7,  accent: "#10b981" },
      { block: "C", rtg: "RTG-06", rtgX:  47.0, lotStart: 13, accent: "#10b981" }
    ];

    laneDefs.forEach((lane) => {
      // Truck transfer lane yellow divider line
      const laneLine = new THREE.Mesh(
        new THREE.PlaneGeometry(0.18, 42),
        this.sharedMats.roadLineYellow
      );
      laneLine.rotation.x = -Math.PI / 2;
      laneLine.position.set(lane.rtgX - 1.8, 0.25, -2.0);
      this.scene.add(laneLine);

      let lotNum = lane.lotStart;
      bayZs.forEach((bz, bIdx) => {
        [0.2, 3.1].forEach((xOff, rIdx) => {
          const lotCode = `${lane.block}${lotNum}`;
          const wx = Number((lane.rtgX + xOff).toFixed(2));
          this.createGroundLotMarking(wx, bz, lotCode, lane.block, lane.rtg, lane.accent);

          [1, 2, 3].forEach((tier) => {
            const wy = Number((1.54 + (tier - 1) * 2.7).toFixed(2));
            this.yardSlotCoords.set(`${lotCode}-${tier}`, {
              slot_code: `${lotCode}-${tier}`,
              block: lane.block,
              lot: lotCode,
              rtg: lane.rtg,
              bay: bIdx + 1,
              row: rIdx + 1,
              tier,
              x: wx,
              y: wy,
              z: bz
            });
          });
          lotNum++;
        });
      });
    });

    // Dedicated animation staging meshes (dynamically repositioned to exact WMS slot world_x/y/z!)
    this.yardPlacedContainerA = this.createContainerMesh(this.scenarioColor, this.scenarioBrand, false);
    this.yardPlacedContainerA.position.set(-46.8, 1.54, -14.0);
    this.yardPlacedContainerA.visible = false;
    this.attachEsealModuleToContainer(this.yardPlacedContainerA);
    this.scene.add(this.yardPlacedContainerA);

    this.yardPlacedContainerB = this.createContainerMesh(this.scenarioColor, this.scenarioBrand, false);
    this.yardPlacedContainerB.position.set(23.2, 1.54, -14.0);
    this.yardPlacedContainerB.visible = false;
    this.attachEsealModuleToContainer(this.yardPlacedContainerB);
    this.scene.add(this.yardPlacedContainerB);
  }

  createGroundLotMarking(wx, wz, lotCode, blockName, rtgCode, accentHex) {
    const canvas = document.createElement("canvas");
    canvas.width = 128;
    canvas.height = 512;
    const ctx = canvas.getContext("2d");

    // Subtle concrete bay fill + crisp painted boundary
    ctx.fillStyle = "rgba(15, 23, 42, 0.24)";
    ctx.fillRect(4, 4, 120, 504);

    ctx.strokeStyle = "rgba(241, 245, 249, 0.72)";
    ctx.lineWidth = 6;
    ctx.strokeRect(5, 5, 118, 502);

    // Corner accent ticks matching block color
    ctx.fillStyle = accentHex;
    ctx.fillRect(4, 4, 120, 14);
    ctx.fillRect(4, 494, 120, 14);

    // Bold readable lot stencil text (e.g. A1, B1, C1)
    ctx.fillStyle = "#f8fafc";
    ctx.font = "900 44px Inter, Arial, sans-serif";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";
    ctx.fillText(lotCode, 64, 240);

    ctx.fillStyle = accentHex;
    ctx.font = "700 18px monospace";
    ctx.fillText("T1-T3", 64, 286);

    const tex = new THREE.CanvasTexture(canvas);
    tex.anisotropy = 4;
    const padMesh = new THREE.Mesh(
      new THREE.PlaneGeometry(2.72, 11.45),
      new THREE.MeshBasicMaterial({ map: tex, transparent: true })
    );
    padMesh.rotation.x = -Math.PI / 2;
    padMesh.position.set(wx, 0.25, wz);
    this.scene.add(padMesh);

    this.registerInteractable(padMesh, {
      title: `Lot WMS ${lotCode} (Blok ${blockName})`,
      subtitle: `${rtgCode} • Alamat Slot ${lotCode}-1 s/d ${lotCode}-3`,
      details: `Koordinat 3D: X=${wx}, Z=${wz} | Status: Tapak Lot Presisi (Kosong / Siap Tumpuk 40FT)`
    });

    // Active-target highlight ring (hidden unless active container targets this lot)
    const hlMat = new THREE.MeshBasicMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.92, side: THREE.DoubleSide });
    const hlGroup = new THREE.Group();
    const t = 0.22;
    const hN = new THREE.Mesh(new THREE.PlaneGeometry(3.0, t), hlMat);
    hN.position.set(0, 0, -5.85);
    const hS = new THREE.Mesh(new THREE.PlaneGeometry(3.0, t), hlMat);
    hS.position.set(0, 0, 5.85);
    const hW = new THREE.Mesh(new THREE.PlaneGeometry(t, 11.9), hlMat);
    hW.position.set(-1.45, 0, 0);
    const hE = new THREE.Mesh(new THREE.PlaneGeometry(t, 11.9), hlMat);
    hE.position.set(1.45, 0, 0);
    [hN, hS, hW, hE].forEach((m) => {
      m.rotation.x = -Math.PI / 2;
      hlGroup.add(m);
    });
    hlGroup.position.set(wx, 0.29, wz);
    hlGroup.visible = false;
    this.scene.add(hlGroup);
    this.yardLotHighlights.set(lotCode, hlGroup);
  }

  setActiveYardSlotCoords(slotObj) {
    if (!slotObj) return;
    const coords = (typeof slotObj === "string")
      ? this.yardSlotCoords.get(slotObj.toUpperCase())
      : {
          x: Number(slotObj.world_x ?? slotObj.x ?? -46.8),
          y: Number(slotObj.world_y ?? slotObj.y ?? 1.54),
          z: Number(slotObj.world_z ?? slotObj.z ?? -14.0),
          block: slotObj.block_name || slotObj.block || "A",
          lot: slotObj.lot_code || slotObj.lot || "A1"
        };
    if (!coords) return;
    if (coords.block === "C") {
      if (this.yardPlacedContainerB) {
        this.yardPlacedContainerB.position.set(coords.x, coords.y, coords.z);
      }
    } else {
      if (this.yardPlacedContainerA) {
        this.yardPlacedContainerA.position.set(coords.x, coords.y, coords.z);
      }
    }
    this.highlightYardLot(coords.lot);
  }

  highlightYardLot(lotCode) {
    if (!this.yardLotHighlights) return;
    const target = lotCode ? String(lotCode).toUpperCase().split("-")[0] : "";
    this.yardLotHighlights.forEach((grp, code) => {
      grp.visible = Boolean(target && code === target);
    });
  }

  focusYardSlot(slotCode) {
    if (!slotCode) return;
    const key = String(slotCode).toUpperCase();
    const info = this.yardSlotCoords && (this.yardSlotCoords.get(key) || this.yardSlotCoords.get(key + "-1"));
    if (!info) return;
    this.highlightYardLot(info.lot);
    this.cameraFollowTarget = null;
    const sideOffsetX = info.block === "C" ? -18 : 18;
    this.transitionCamera(
      new THREE.Vector3(info.x + sideOffsetX, info.y + 15, info.z + 20),
      new THREE.Vector3(info.x, info.y + 1.0, info.z),
      900
    );
  }

  syncYardFromDatabase(yardSlots = [], containers = [], activeContainerNo = null) {
    if (!this.scene || !this.dbYardMeshes) return;

    const containerMap = new Map();
    (containers || []).forEach((c) => {
      if (c && c.container_no) containerMap.set(String(c.container_no).toUpperCase(), c);
    });

    const activeOccupiedCodes = new Set();
    let activeLotToHighlight = "";

    (yardSlots || []).forEach((ys) => {
      const slotCode = String(ys.slot_code || "").toUpperCase();
      const hasBox = Boolean(ys.container_no && ys.slot_status && ys.slot_status !== "EMPTY");
      if (!slotCode) return;

      // Keep coordinate map up to date with DB world_x/y/z
      if (ys.world_x !== undefined && ys.world_z !== undefined) {
        this.yardSlotCoords.set(slotCode, {
          slot_code: slotCode,
          block: ys.block_name || slotCode.charAt(0),
          lot: ys.lot_code || slotCode.split("-")[0],
          rtg: ys.rtg_code || "RTG-01",
          bay: Number(ys.bay_no || 1),
          row: Number(ys.row_no || 1),
          tier: Number(ys.tier_no || 1),
          x: Number(ys.world_x),
          y: Number(ys.world_y || 1.54),
          z: Number(ys.world_z)
        });
      }

      if (!hasBox) return;

      const cnUpper = String(ys.container_no).toUpperCase();
      // Anti-Ghost Container Guard: skip static slot mesh while container is actively carried by Truck/RTG/STS
      if (this.inTransitContainerNo && cnUpper === String(this.inTransitContainerNo).toUpperCase()) {
        return;
      }

      activeOccupiedCodes.add(slotCode);
      const cMeta = containerMap.get(cnUpper) || {};
      const wx = Number(ys.world_x ?? (this.yardSlotCoords.get(slotCode)?.x ?? 0));
      const wy = Number(ys.world_y ?? (this.yardSlotCoords.get(slotCode)?.y ?? 1.54));
      const wz = Number(ys.world_z ?? (this.yardSlotCoords.get(slotCode)?.z ?? 0));
      const colorHex = cMeta.brand_color ? parseInt(String(cMeta.brand_color).replace("#", ""), 16) : 0x0284c7;
      const esealSt = String(cMeta.eseal_status || (ys.flow_type === "OUTBOUND" ? "UNSEALED" : "LOCKED")).toUpperCase();
      const isTargetActive = Boolean(activeContainerNo && cnUpper === String(activeContainerNo).toUpperCase());

      if (isTargetActive) {
        activeLotToHighlight = ys.lot_code || slotCode.split("-")[0];
      }

      let mesh = this.dbYardMeshes.get(slotCode);
      const needsRebuild = !mesh || mesh.userData.containerNo !== cnUpper || mesh.userData.colorHex !== colorHex;

      if (needsRebuild) {
        if (mesh) {
          this.unregisterInteractable(mesh);
          this.scene.remove(mesh);
          this.dbYardMeshes.delete(slotCode);
        }
        mesh = this.createContainerMesh(colorHex, cnUpper, false);
        mesh.position.set(wx, wy, wz);
        mesh.userData.slotCode = slotCode;
        mesh.userData.containerNo = cnUpper;
        mesh.userData.colorHex = colorHex;
        this.attachEsealModuleToContainer(mesh);
        this.scene.add(mesh);
        this.dbYardMeshes.set(slotCode, mesh);
      } else {
        mesh.position.set(wx, wy, wz);
      }

      // Apply real E-Seal visual state (UNSEALED = mechanical padlock, LOCKED/UNLOCKED/TAMPERED = JT701)
      const hw = mesh.userData.esealBox;
      if (hw && hw.userData && hw.userData.esealParts) {
        const parts = hw.userData.esealParts;
        const isUnsealed = esealSt.includes("UNSEAL") || esealSt.includes("MENUNGGU");
        const isTampered = esealSt.includes("TAMPER") || esealSt.includes("BREACH");
        const isUnlocked = !isUnsealed && (esealSt.includes("UNLOCK") || esealSt.includes("RELEASE"));

        if (parts.mechGroup) parts.mechGroup.visible = isUnsealed;
        if (parts.jtGroup) parts.jtGroup.visible = !isUnsealed;
        const ledMesh = parts.lockLed || parts.ledLock;
        if (ledMesh && ledMesh.material) {
          const ledCol = isTampered ? 0xef4444 : (isUnlocked ? 0x38bdf8 : 0x10b981);
          ledMesh.material.color.setHex(ledCol);
          if (ledMesh.material.emissive) ledMesh.material.emissive.setHex(ledCol);
        }
      }

      // Register live MySQL tooltip for hover/click inspection
      const flowLbl = (cMeta.flow_type || ys.flow_type || "INBOUND").toUpperCase();
      const compLbl = cMeta.owner_company || "-";
      const commLbl = cMeta.commodity || "-";
      const custLbl = cMeta.customs_status || ys.slot_status || "-";
      this.registerInteractable(mesh, {
        title: `${cnUpper} — Lot ${slotCode} (Blok ${ys.block_name})`,
        subtitle: `${flowLbl} • ${cMeta.size_teu || "40FT"} • ${ys.rtg_code || "RTG"} • Tier ${ys.tier_no || 1}`,
        details: `${compLbl} | ${commLbl} | Pabean: ${custLbl} | E-Seal: ${esealSt}`
      });
    });

    // Remove meshes for slots that are now EMPTY in MySQL (and prune from raycaster arrays!)
    Array.from(this.dbYardMeshes.keys()).forEach((slotCode) => {
      if (!activeOccupiedCodes.has(slotCode)) {
        const oldMesh = this.dbYardMeshes.get(slotCode);
        if (oldMesh) {
          this.unregisterInteractable(oldMesh);
          this.scene.remove(oldMesh);
        }
        this.dbYardMeshes.delete(slotCode);
      }
    });

    // Sync loaded Outbound containers onto their exact empty ship deck bay (delegated to syncVesselFromDatabase)
    if (typeof window !== "undefined" && window.INITIAL_DB_DATA && Array.isArray(window.INITIAL_DB_DATA.vesselSlots)) {
      this.syncVesselFromDatabase(window.INITIAL_DB_DATA.vesselSlots, containers);
    }

    // Highlight active container's lot pad & resolve active DB mesh for Bea Cukai officer targeting
    this.activeDbYardMesh = null;
    if (activeContainerNo) {
      const targetUpper = String(activeContainerNo).toUpperCase();
      this.dbYardMeshes.forEach((m) => {
        if (m.userData && m.userData.containerNo === targetUpper) {
          this.activeDbYardMesh = m;
        }
      });
    }
    if (this.activeDbYardMesh || (!this.isMoving && !this.isExtMoving)) {
      if (this.yardPlacedContainerA) this.yardPlacedContainerA.visible = false;
      if (this.yardPlacedContainerB) this.yardPlacedContainerB.visible = false;
    }
    this.highlightYardLot(activeLotToHighlight);
  }

  /**
   * Synchronizes real MySQL vessel_slots (BAY1-S1..BAY2-S4) persistently onto the 3D vessel deck
   * so loaded export containers survive page refresh and never clip decorative ship cargo.
   */
  syncVesselFromDatabase(vesselSlots = [], containers = []) {
    if (!this.shipOutboundBayMeshes || this.shipOutboundBayMeshes.size === 0) return;
    const containerMap = new Map();
    (containers || []).forEach((c) => {
      if (c && c.container_no) containerMap.set(String(c.container_no).toUpperCase(), c);
    });

    const occupiedMap = new Map();
    (vesselSlots || []).forEach((vs) => {
      const code = String(vs.slot_code || "").toUpperCase();
      if (code && vs.container_no && vs.slot_status && vs.slot_status !== "EMPTY") {
        occupiedMap.set(code, vs);
      }
    });

    this.shipOutboundBayMeshes.forEach((bayMesh, bayCode) => {
      const vs = occupiedMap.get(bayCode);
      if (vs) {
        const cnUpper = String(vs.container_no).toUpperCase();
        // Anti-Ghost Guard: hide on deck while STS-02 is still hoisting it
        if (this.inTransitContainerNo && cnUpper === String(this.inTransitContainerNo).toUpperCase()) {
          bayMesh.visible = false;
          return;
        }
        const cMeta = containerMap.get(cnUpper) || {};
        const colorHex = cMeta.brand_color ? parseInt(String(cMeta.brand_color).replace("#", ""), 16) : 0x059669;
        bayMesh.material = this.getContainerMaterialSet(colorHex, cnUpper, true);
        bayMesh.visible = true;
        this.registerInteractable(bayMesh, {
          title: `${cnUpper} — Slot Kapal ${bayCode}`,
          subtitle: `OUTBOUND EXPORTED • ${cMeta.size_teu || "40FT"} • STS-02 Bay ${vs.bay_no} Row ${vs.row_no}`,
          details: `${cMeta.owner_company || "-"} | ${cMeta.commodity || "-"} | E-Seal: ${cMeta.eseal_status || "LOCKED"}`
        });
      } else {
        bayMesh.visible = false;
      }
    });
  }

  /**
   * Keeps berthed inbound feeder ship deck visually accurate for multi-container inbound queues.
   */
  syncInboundDeckFromDatabase(queuedInboundCount = 0) {
    const count = Math.max(0, Number(queuedInboundCount || 0));
    if (this.shipTargetContainer) {
      this.shipTargetContainer.visible = count > 0;
    }
    if (this.shipGroup && count > 0 && Math.abs(this.shipGroup.position.x) > 1.5 && !this.isMoving) {
      this.shipGroup.position.set(0, -0.5, -62.0);
    }
  }

  departEmptyInboundVesselAnimation(onComplete = null) {
    if (!this.shipGroup) {
      if (onComplete) onComplete();
      return;
    }
    this.setCameraFollow("SHIP", false);
    this.playSoundEffect("ship_horn");
    this.animateProperty(this.shipGroup.position, "x", 96.0, 2800, () => {
      this.shipGroup.position.x = -54.0;
      this.setCameraFollow(null);
      if (onComplete) onComplete();
    });
  }

  getJT701FaceTexture() {
    if (this._jt701Texture) return this._jt701Texture;
    const c = document.createElement("canvas");
    c.width = 512;
    c.height = 768;
    const ctx = c.getContext("2d");

    // Rugged Safety-Orange Shockproof Outer Bumper (Matching Reference Image 2!)
    ctx.fillStyle = "#ea580c";
    ctx.fillRect(0, 0, 512, 768);
    ctx.strokeStyle = "#9a3412";
    ctx.lineWidth = 14;
    ctx.strokeRect(7, 7, 498, 754);

    // Inner Matte Charcoal Tactical Faceplate
    ctx.fillStyle = "#2d3540";
    ctx.beginPath();
    ctx.roundRect(54, 48, 404, 672, 34);
    ctx.fill();
    ctx.strokeStyle = "#475569";
    ctx.lineWidth = 6;
    ctx.stroke();

    // Rugged side grip notches painted along orange frame edges
    ctx.fillStyle = "#c2410c";
    for (let ny = 150; ny <= 590; ny += 52) {
      ctx.fillRect(10, ny, 34, 24);
      ctx.fillRect(468, ny, 34, 24);
    }

    // Crisp White JOINTECH Wordmark at Top
    ctx.fillStyle = "#f1f5f9";
    ctx.font = "900 44px Inter, Arial, sans-serif";
    ctx.textAlign = "center";
    ctx.fillText("JOINTECH", 256, 132);

    ctx.fillStyle = "#94a3b8";
    ctx.font = "700 22px monospace";
    ctx.fillText("JT701 SMART E-SEAL", 256, 174);

    // Status LED legend row (GPS • GSM • LOCK)
    ctx.fillStyle = "#1e293b";
    ctx.beginPath();
    ctx.roundRect(96, 206, 320, 68, 14);
    ctx.fill();
    ctx.fillStyle = "#cbd5e1";
    ctx.font = "700 18px monospace";
    ctx.fillText("GPS       GSM      LOCK", 256, 256);

    // Center Wireless RFID Wave Icon ((•)) matching Reference Image 2
    ctx.strokeStyle = "#e2e8f0";
    ctx.lineWidth = 8;
    [34, 62, 90].forEach((r) => {
      ctx.beginPath();
      ctx.arc(256, 400, r, -Math.PI * 0.28, Math.PI * 0.28);
      ctx.stroke();
      ctx.beginPath();
      ctx.arc(256, 400, r, Math.PI - Math.PI * 0.28, Math.PI + Math.PI * 0.28);
      ctx.stroke();
    });
    ctx.fillStyle = "#f8fafc";
    ctx.beginPath();
    ctx.arc(256, 400, 12, 0, Math.PI * 2);
    ctx.fill();

    ctx.fillStyle = "#e2e8f0";
    ctx.font = "800 46px Inter, Arial, sans-serif";
    ctx.fillText("RFID", 256, 548);

    // Bottom Bea Cukai Serial Strip
    ctx.fillStyle = "#1e293b";
    ctx.fillRect(96, 594, 320, 68);
    ctx.fillStyle = "#fb923c";
    ctx.font = "700 21px monospace";
    ctx.fillText("DJBC • BEA CUKAI RI", 256, 636);

    const tex = new THREE.CanvasTexture(c);
    tex.encoding = THREE.sRGBEncoding;
    this._jt701Texture = tex;
    return tex;
  }

  getCustomsDocTexture() {
    if (this._customsDocTexture) return this._customsDocTexture;
    const c = document.createElement("canvas");
    c.width = 256;
    c.height = 340;
    const ctx = c.getContext("2d");

    // Rugged Tablet Screen (White/Slate CEISA Inspection UI matching Reference Image 2)
    ctx.fillStyle = "#f1f5f9";
    ctx.fillRect(0, 0, 256, 340);

    // Top Navy App Bar
    ctx.fillStyle = "#0f172a";
    ctx.fillRect(0, 0, 256, 46);
    ctx.fillStyle = "#38bdf8";
    ctx.font = "800 13px sans-serif";
    ctx.textAlign = "left";
    ctx.fillText("CEISA 4.0 INSPECTOR", 14, 24);
    ctx.fillStyle = "#94a3b8";
    ctx.font = "600 10px monospace";
    ctx.fillText("BC 2.3 / PEB • E-SEAL LIVE", 14, 39);

    // Tabular manifest rows matching the rugged tablet in Reference Image 2
    for (let i = 0; i < 8; i++) {
      const y = 62 + i * 26;
      ctx.fillStyle = i % 2 === 0 ? "#ffffff" : "#e2e8f0";
      ctx.fillRect(10, y, 236, 22);
      ctx.fillStyle = "#10b981";
      ctx.fillRect(16, y + 6, 10, 10);
      ctx.fillStyle = "#334155";
      ctx.fillRect(34, y + 8, 92 - (i % 3) * 14, 6);
      ctx.fillStyle = "#64748b";
      ctx.fillRect(156, y + 8, 76, 6);
    }

    // Bottom Green Verification Pill
    ctx.fillStyle = "#059669";
    ctx.beginPath();
    ctx.roundRect(14, 286, 228, 38, 8);
    ctx.fill();
    ctx.fillStyle = "#ffffff";
    ctx.font = "800 14px sans-serif";
    ctx.textAlign = "center";
    ctx.fillText("✓ MANIFEST & E-SEAL VALID", 128, 310);

    const tex = new THREE.CanvasTexture(c);
    tex.encoding = THREE.sRGBEncoding;
    this._customsDocTexture = tex;
    return tex;
  }

  createEsealHardwareGroup(registerClick = true) {
    const root = new THREE.Group();

    // A) Plain Mechanical Padlock (Container arrives from outside with simple padlock — NO E-Seal yet)
    const mechGroup = new THREE.Group();
    const padlockBody = new THREE.Mesh(
      new THREE.BoxGeometry(0.24, 0.28, 0.14),
      new THREE.MeshStandardMaterial({ color: 0x94a3b8, metalness: 0.7, roughness: 0.35 })
    );
    const padlockShackle = new THREE.Mesh(
      new THREE.TorusGeometry(0.09, 0.024, 8, 16, Math.PI),
      new THREE.MeshStandardMaterial({ color: 0xd97706, metalness: 0.75, roughness: 0.3 })
    );
    padlockShackle.position.set(0, 0.14, 0);
    mechGroup.add(padlockBody, padlockShackle);
    mechGroup.visible = false;
    root.add(mechGroup);

    // B) Rugged Orange & Charcoal Jointech RFID E-Seal (Matching Reference Image 2!)
    const jtGroup = new THREE.Group();
    const bumperMat = new THREE.MeshStandardMaterial({ color: 0xea580c, roughness: 0.48, metalness: 0.14 });
    const faceMat = new THREE.MeshStandardMaterial({
      map: this.getJT701FaceTexture(),
      roughness: 0.34,
      metalness: 0.16
    });
    const jtBodyMats = [bumperMat, bumperMat, bumperMat, bumperMat, bumperMat, faceMat]; // -Z index 5 faces outward rear door!
    const jtBody = new THREE.Mesh(new THREE.BoxGeometry(0.66, 0.94, 0.25), jtBodyMats);
    jtGroup.add(jtBody);

    // Vertical Galvanized Steel Container Door Locking Rods & Cam Hasp behind E-Seal
    const rodMat = new THREE.MeshStandardMaterial({ color: 0x9aa4ae, metalness: 0.72, roughness: 0.38 });
    [-0.48, 0.48].forEach((rx) => {
      const rod = new THREE.Mesh(new THREE.CylinderGeometry(0.032, 0.032, 2.3, 8), rodMat);
      rod.position.set(rx, 0.05, 0.14);
      jtGroup.add(rod);
    });
    const haspRing = new THREE.Mesh(
      new THREE.TorusGeometry(0.08, 0.022, 8, 12),
      this.sharedMats.darkSteel
    );
    haspRing.position.set(0, 0.72, 0.10);
    jtGroup.add(haspRing);

    // Rear mounting magnet block
    const magnetBack = new THREE.Mesh(
      new THREE.BoxGeometry(0.46, 0.74, 0.08),
      new THREE.MeshStandardMaterial({ color: 0x334155, metalness: 0.6, roughness: 0.4 })
    );
    magnetBack.position.set(0, -0.02, 0.13);
    jtGroup.add(magnetBack);

    // Twin metallic lock rope collars at top of JT701
    const collarMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, metalness: 0.82, roughness: 0.26 });
    [-0.19, 0.19].forEach((bx) => {
      const collar = new THREE.Mesh(new THREE.CylinderGeometry(0.048, 0.052, 0.10, 12), collarMat);
      collar.position.set(bx, 0.49, 0);
      jtGroup.add(collar);
    });

    // Thick Braided Metallic Steel Lock Cable Shackle
    const cableMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, metalness: 0.85, roughness: 0.28 });
    const cable = new THREE.Mesh(new THREE.TorusGeometry(0.20, 0.036, 10, 22, Math.PI), cableMat);
    cable.position.set(0, 0.50, 0);
    jtGroup.add(cable);

    // 3 Horizontal Live Emissive Status LEDs across Top Charcoal Bar (GPS, GSM, LOCK)
    const mkLed = (xPos, hex) => {
      const m = new THREE.Mesh(
        new THREE.SphereGeometry(0.032, 10, 10),
        new THREE.MeshStandardMaterial({ color: hex, emissive: hex, emissiveIntensity: 1.5, roughness: 0.2 })
      );
      m.position.set(xPos, 0.18, -0.13);
      jtGroup.add(m);
      return m;
    };
    const gpsLed = mkLed(-0.13, 0x38bdf8);
    const gsmLed = mkLed(0.0, 0x10b981);
    const lockLed = mkLed(0.13, 0x10b981);

    // Pulsing Interactive Click Target Halo (shown when waiting for user to click & lock)
    const hitRingMat = new THREE.MeshBasicMaterial({
      color: 0x38bdf8,
      side: THREE.DoubleSide,
      transparent: true,
      opacity: 0.88
    });
    const hitRing = new THREE.Mesh(new THREE.RingGeometry(0.62, 0.76, 32), hitRingMat);
    hitRing.position.set(0, 0.05, -0.16);
    hitRing.visible = false;
    jtGroup.add(hitRing);

    // Generous raycaster click proxy
    if (registerClick) {
      const hitProxy = new THREE.Mesh(
        new THREE.BoxGeometry(1.15, 1.45, 0.65),
        new THREE.MeshBasicMaterial({ transparent: true, opacity: 0.0, depthWrite: false })
      );
      hitProxy.position.set(0, 0.1, -0.1);
      hitProxy.userData.isInteractiveEseal = true;
      jtGroup.add(hitProxy);
      jtBody.userData.isInteractiveEseal = true;
      cable.userData.isInteractiveEseal = true;
      this.esealClickTargets.push(hitProxy, jtBody, cable);
    }

    root.add(jtGroup);
    root.userData.esealParts = { mechGroup, jtGroup, cable, gpsLed, gsmLed, lockLed, hitRing };
    return root;
  }

  attachEsealModuleToContainer(containerMesh) {
    if (!containerMesh) return null;
    const hw = this.createEsealHardwareGroup(true);
    hw.position.set(0, 0.02, -5.72);
    containerMesh.add(hw);
    containerMesh.userData.esealBox = hw;
    containerMesh.userData.esealCable = hw.userData.esealParts.cable;
    return hw;
  }

  createYardPad(x, z, width, depth, titleLine1, titleLine2, bgHex, borderHex, badgeW = 24, badgeH = 6.0) {
    // Yard Concrete Pad
    const pad = new THREE.Mesh(
      new THREE.BoxGeometry(width, 0.12, depth),
      new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.85 })
    );
    pad.position.set(x, 0.16, z);
    pad.receiveShadow = true;
    this.scene.add(pad);

    // Glowing Colored Border Strips around the Block
    const borderMat = new THREE.MeshBasicMaterial({ color: borderHex });
    const bThick = 0.55;
    const nStrip = new THREE.Mesh(new THREE.PlaneGeometry(width, bThick), borderMat);
    nStrip.rotation.x = -Math.PI / 2;
    nStrip.position.set(x, 0.24, z - depth / 2);
    this.scene.add(nStrip);

    const sStrip = new THREE.Mesh(new THREE.PlaneGeometry(width, bThick), borderMat);
    sStrip.rotation.x = -Math.PI / 2;
    sStrip.position.set(x, 0.24, z + depth / 2);
    this.scene.add(sStrip);

    const wStrip = new THREE.Mesh(new THREE.PlaneGeometry(bThick, depth), borderMat);
    wStrip.rotation.x = -Math.PI / 2;
    wStrip.position.set(x - width / 2, 0.24, z);
    this.scene.add(wStrip);

    const eStrip = new THREE.Mesh(new THREE.PlaneGeometry(bThick, depth), borderMat);
    eStrip.rotation.x = -Math.PI / 2;
    eStrip.position.set(x + width / 2, 0.24, z);
    this.scene.add(eStrip);

    // Two-Line Block Header Badge at the North Edge of the Block
    const canvas = document.createElement("canvas");
    canvas.width = 512;
    canvas.height = 128;
    const ctx = canvas.getContext("2d");

    ctx.fillStyle = bgHex;
    ctx.beginPath();
    ctx.roundRect(6, 6, 500, 116, 26);
    ctx.fill();
    ctx.strokeStyle = borderHex;
    ctx.lineWidth = 6;
    ctx.stroke();

    ctx.fillStyle = "#ffffff";
    ctx.font = "900 40px Inter, Arial, sans-serif";
    ctx.textAlign = "center";
    ctx.fillText(titleLine1, 256, 52);
    ctx.font = "bold 26px Inter, Arial, sans-serif";
    ctx.fillText(titleLine2, 256, 94);

    const tex = new THREE.CanvasTexture(canvas);
    const badge = new THREE.Mesh(
      new THREE.PlaneGeometry(badgeW, badgeH),
      new THREE.MeshBasicMaterial({ map: tex, transparent: true })
    );
    badge.rotation.x = -Math.PI / 2;
    badge.position.set(x, 0.28, z - depth / 2 + 3.4);
    this.scene.add(badge);
  }

  createRTGCrane(xPos, zPos, labelText, mainMat, badgeBgHex) {
    const rtgGroup = new THREE.Group();
    rtgGroup.position.set(xPos, 0.2, zPos);

    const darkMat = this.sharedMats.darkSteel;
    const yellowMat = this.sharedMats.safetyYellow;

    const legCoords = [
      [-5.6, -5.2],
      [5.6, -5.2],
      [-5.6, 5.2],
      [5.6, 5.2]
    ];

    legCoords.forEach(([lx, lz]) => {
      const bogie = new THREE.Mesh(new THREE.BoxGeometry(0.9, 1.1, 2.6), yellowMat);
      bogie.position.set(lx, 0.8, lz);
      rtgGroup.add(bogie);

      [-0.8, 0.8].forEach((wz) => {
        const tire = new THREE.Mesh(this.sharedGeos.tireZ, this.sharedMats.tireRubber);
        tire.scale.set(1.2, 1.2, 1.2);
        tire.position.set(lx, 0.6, lz + wz);
        rtgGroup.add(tire);
      });

      const col = new THREE.Mesh(new THREE.BoxGeometry(0.8, 14.2, 0.8), mainMat);
      col.position.set(lx, 8.0, lz);
      col.castShadow = true;
      rtgGroup.add(col);
    });

    [-5.6, 5.6].forEach((lx) => {
      const sill = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.85, 11.2), mainMat);
      sill.position.set(lx, 1.9, 0);
      rtgGroup.add(sill);

      const topSide = new THREE.Mesh(new THREE.BoxGeometry(0.85, 1.0, 11.4), mainMat);
      topSide.position.set(lx, 15.0, 0);
      rtgGroup.add(topSide);
    });

    [-5.2, 5.2].forEach((lz) => {
      const girder = new THREE.Mesh(new THREE.BoxGeometry(12.2, 1.3, 0.95), mainMat);
      girder.position.set(0, 15.4, lz);
      girder.castShadow = true;
      rtgGroup.add(girder);
    });

    // Compact RTG Pill Badge on Top Cross Girder (Readable from both 2D Top-Down & 3D Perspective!)
    const signTop = this.createSignboardMesh(labelText, "", 6.2, 1.5, badgeBgHex, "#ffffff");
    signTop.position.set(0, 16.3, 0);
    signTop.rotation.x = -Math.PI / 3;
    rtgGroup.add(signTop);

    const trolleyGroup = new THREE.Group();
    trolleyGroup.position.set(1.65, 15.7, 0);

    const trolleyFrame = new THREE.Mesh(new THREE.BoxGeometry(3.2, 0.55, 3.6), yellowMat);
    trolleyGroup.add(trolleyFrame);

    const cablesGroup = new THREE.Group();
    cablesGroup.position.set(0, -0.4, 0);
    [-0.9, 0.9].forEach((cx) => {
      [-3.4, 3.4].forEach((cz) => {
        const cable = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 1.0, 6), darkMat);
        cable.position.set(cx, -0.5, cz);
        cablesGroup.add(cable);
      });
    });
    cablesGroup.scale.y = 3.5;
    trolleyGroup.add(cablesGroup);

    const spreaderGroup = new THREE.Group();
    spreaderGroup.position.set(0, -3.9, 0);

    const spreaderBar = new THREE.Mesh(new THREE.BoxGeometry(2.55, 0.55, 11.2), yellowMat);
    spreaderGroup.add(spreaderBar);

    const liftedContainer = this.createContainerMesh(this.scenarioColor, this.scenarioBrand, false);
    liftedContainer.position.set(0, -1.62, 0);
    liftedContainer.visible = false;
    spreaderGroup.add(liftedContainer);

    trolleyGroup.add(spreaderGroup);
    rtgGroup.add(trolleyGroup);

    this.registerInteractable(trolleyFrame, {
      title: `${labelText} — Yard Gantry Crane`,
      subtitle: "Rubber-Tired Gantry (RTG) 1-Over-5 High",
      details: "Span: Container Stack + Truck Transfer Lane | SWL: 41 Ton | Telemetry: Online"
    });

    this.scene.add(rtgGroup);

    return {
      group: rtgGroup,
      trolley: trolleyGroup,
      cables: cablesGroup,
      spreader: spreaderGroup,
      container: liftedContainer
    };
  }

  /* ==============================================================
     WEST & EAST BUILDINGS (MATCHING REFERENCE IMAGES 1 & 2)
     ============================================================== */
  buildCustomsAndAdminZones() {
    // 1. WEST ZONE: KANTOR OPERASIONAL (X = -83.5, Z = -16.5)
    this.createIndustrialBuilding(
      -83.5,
      -16.5,
      13.5,
      7.6,
      22.0,
      "KANTOR OPERASIONAL",
      "ADMINISTRASI & CEISA PLB",
      "#0f172a",
      "#38bdf8"
    );

    // 2. WEST ZONE: WORKSHOP & MAINTENANCE (X = -83.5, Z = +4.5)
    this.createIndustrialBuilding(
      -83.5,
      4.5,
      13.5,
      6.8,
      13.5,
      "WORKSHOP & MAINTENANCE",
      "PERAWATAN ALAT BERAT",
      "#0f172a",
      "#f59e0b"
    );

    // 3. WEST ZONE: FASILITAS PENDUKUNG (X = -83.5, Z = +20.5)
    this.createIndustrialBuilding(
      -83.5,
      20.5,
      13.5,
      5.8,
      10.5,
      "FASILITAS PENDUKUNG",
      "UTILITAS & KLINIK",
      "#0f172a",
      "#94a3b8"
    );

    // 4. EAST ZONE: WAREHOUSE (PLB) (X = +83.5, Z = -14.0)
    const whGroup = this.createIndustrialBuilding(
      83.5,
      -14.0,
      14.5,
      8.5,
      25.0,
      "WAREHOUSE (PLB)",
      "PUSAT LOGISTIK BERIKAT",
      "#0f172a",
      "#38bdf8"
    );

    // Operable Roll-Up Doors on West Face of Warehouse PLB
    this.whLargeDoor = new THREE.Mesh(
      new THREE.BoxGeometry(0.3, 4.4, 4.2),
      this.sharedMats.darkSteel
    );
    this.whLargeDoor.position.set(-7.3, 2.4, -3.5);
    whGroup.add(this.whLargeDoor);

    this.whSmallDoor = new THREE.Mesh(
      new THREE.BoxGeometry(0.3, 3.6, 2.8),
      this.sharedMats.darkSteel
    );
    this.whSmallDoor.position.set(-7.3, 2.0, 4.5);
    whGroup.add(this.whSmallDoor);

    // Two Parked Box Trucks in Warehouse PLB Loading Court (X = +83.5, Z = +4.5 & +9.0, like Reference Images 1 & 2!)
    [3.8, 8.2].forEach((pz, idx) => {
      const parked = this.createDetailedTruckGroup(
        idx === 0 ? 0xf8fafc : 0xdc2626,
        idx === 0 ? 0xe2e8f0 : 0xea580c,
        idx === 0 ? "PLB LOGISTICS" : "MSC",
        true
      );
      parked.group.scale.set(0.68, 0.68, 0.68);
      parked.group.position.set(83.5, 0.2, pz);
      parked.group.rotation.y = -Math.PI / 2;
      this.scene.add(parked.group);
    });

    // 5. EAST ZONE: GEDUNG KARANTINA (X = +83.5, Z = +20.0)
    this.createIndustrialBuilding(
      83.5,
      20.0,
      14.0,
      6.5,
      12.5,
      "GEDUNG KARANTINA",
      "INSPEKSI FISIK & BEACUKAI",
      "#450a0a",
      "#f87171"
    );
  }

  createIndustrialBuilding(x, z, w, h, d, title, subtitle, badgeBg, badgeBorder) {
    // Register AABB collider so CameraDirector never clips through buildings
    if (this.buildingColliders) {
      this.buildingColliders.push({
        minX: x - w / 2 - 1.6,
        maxX: x + w / 2 + 1.6,
        minZ: z - d / 2 - 1.6,
        maxZ: z + d / 2 + 1.6,
        maxY: h + 1.8
      });
    }
    const group = new THREE.Group();
    group.position.set(x, 0.2, z);

    const body = new THREE.Mesh(
      new THREE.BoxGeometry(w, h, d),
      this.sharedMats.whiteWall
    );
    body.position.y = h / 2;
    body.castShadow = true;
    body.receiveShadow = true;
    group.add(body);

    const roof = new THREE.Mesh(
      new THREE.BoxGeometry(w + 0.8, 0.6, d + 0.8),
      this.sharedMats.roofGray
    );
    roof.position.y = h + 0.3;
    group.add(roof);

    // Clean Roof Label Badge (Readable in both 2D Map & 3D Perspective!)
    const canvas = document.createElement("canvas");
    canvas.width = 512;
    canvas.height = 128;
    const ctx = canvas.getContext("2d");
    ctx.fillStyle = badgeBg;
    ctx.beginPath();
    ctx.roundRect(6, 6, 500, 116, 20);
    ctx.fill();
    ctx.strokeStyle = badgeBorder;
    ctx.lineWidth = 6;
    ctx.stroke();

    ctx.fillStyle = "#ffffff";
    ctx.font = "900 32px Inter, Arial, sans-serif";
    ctx.textAlign = "center";
    ctx.fillText(title, 256, 52);
    ctx.fillStyle = badgeBorder;
    ctx.font = "bold 20px Inter, Arial, sans-serif";
    ctx.fillText(subtitle, 256, 92);

    const tex = new THREE.CanvasTexture(canvas);
    const roofBadge = new THREE.Mesh(
      new THREE.PlaneGeometry(Math.min(w - 1, 12.5), 3.2),
      new THREE.MeshBasicMaterial({ map: tex, transparent: true })
    );
    roofBadge.rotation.x = -Math.PI / 2;
    roofBadge.position.set(0, h + 0.65, 0);
    group.add(roofBadge);

    this.registerInteractable(body, {
      title,
      subtitle,
      details: "Fasilitas Kawasan Pabean Terpadu Pusat Logistik Berikat (PLB)"
    });

    this.scene.add(group);
    return group;
  }

  /* ==============================================================
     DUAL CUSTOMS GATE PORTALS (GATE IN AT X=-32.5, GATE OUT AT X=+32.5)
     Matching Reference Images 1 & 2 and app.js coordinates!
     ============================================================== */
  buildGatesAndPerimeter() {
    // 1. GATE IN & WEIGHBRIDGE (Centered at X = -32.5, Z = +40.0 directly below Block A!)
    this.rfidGate = this.createGateComplex(
      -32.5,
      40.0,
      "GATE IN",
      0x0284c7,
      "#0284c7",
      "#38bdf8",
      true
    );

    // 2. GATE OUT & WEIGHBRIDGE (Centered at X = +32.5, Z = +40.0 directly below Block B!)
    this.createGateComplex(
      32.5,
      40.0,
      "GATE OUT",
      0x059669,
      "#065f46",
      "#10b981",
      false
    );

    // 3. Perimeter Security Fence (PAGAR KEAMANAN along Z = +52.5)
    const wallSegments = [
      [-69.0, 44.0], // West of Gate In
      [0.0, 36.0],   // Center Island between Gate In and Gate Out
      [69.0, 44.0]   // East of Gate Out
    ];
    wallSegments.forEach(([wx, wLen]) => {
      const wall = new THREE.Mesh(
        new THREE.BoxGeometry(wLen, 1.8, 0.4),
        this.sharedMats.midSteel
      );
      wall.position.set(wx, 1.1, 52.5);
      wall.castShadow = true;
      this.scene.add(wall);
    });

    this.createGroundBadge(-68.0, 52.5, "PAGAR KEAMANAN", 15, 2.2, "#0f172a", "#cbd5e1", "#64748b", 2.15);
  }

  createGateComplex(xPos, zPos, titleText, canopyColorHex, badgeBgHex, glowHex, isGateIn) {
    const gateGroup = new THREE.Group();
    gateGroup.position.set(xPos, 0.2, zPos);

    // Apron extension connecting Gate to Highway (Z = -10 to +16)
    const gateApron = new THREE.Mesh(
      new THREE.PlaneGeometry(24.0, 26.0),
      this.sharedMats.asphaltDark
    );
    gateApron.rotation.x = -Math.PI / 2;
    gateApron.position.set(0, 0.02, 3.0);
    gateGroup.add(gateApron);

    // Central WEIGHBRIDGE Deck Plate
    const wbDeck = new THREE.Mesh(
      new THREE.BoxGeometry(5.6, 0.22, 13.0),
      new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.5, metalness: 0.5 })
    );
    wbDeck.position.set(0, 0.12, 2.0);
    gateGroup.add(wbDeck);

    this.createGroundBadge(xPos, zPos + 5.5, "WEIGHBRIDGE", 9.5, 2.0, "#1e293b", "#ffffff", glowHex, 0.46);

    // Sleek RFID Scanner Portal Arches on Left & Right of Weighbridge (Generous clearance around truck)
    const glowMat = new THREE.MeshBasicMaterial({ color: glowHex });
    [-4.8, 4.8].forEach((gx) => {
      [-1.0, 5.0].forEach((gz) => {
        const scannerPost = new THREE.Mesh(new THREE.BoxGeometry(0.45, 5.8, 0.85), glowMat);
        scannerPost.position.set(gx, 2.9, gz);
        gateGroup.add(scannerPost);
      });
      const scannerBeam = new THREE.Mesh(new THREE.BoxGeometry(0.5, 0.5, 6.8), glowMat);
      scannerBeam.position.set(gx, 5.9, 2.0);
      gateGroup.add(scannerBeam);

      const pillar = new THREE.Mesh(new THREE.BoxGeometry(0.65, 6.8, 0.65), this.sharedMats.darkSteel);
      pillar.position.set(gx, 3.4, -3.5);
      gateGroup.add(pillar);
    });

    // White Guard Booths on Left & Right (X = ±10.5, Z = +5.0, matching Reference Images 1 & 2!)
    [-10.5, 10.5].forEach((bx) => {
      const booth = new THREE.Mesh(new THREE.BoxGeometry(3.2, 3.4, 3.6), this.sharedMats.whiteWall);
      booth.position.set(bx, 1.7, 5.0);
      booth.castShadow = true;
      gateGroup.add(booth);

      const bRoof = new THREE.Mesh(new THREE.BoxGeometry(3.6, 0.35, 4.0), this.sharedMats.roofGray);
      bRoof.position.set(bx, 3.55, 5.0);
      gateGroup.add(bRoof);
    });

    // Main Overhead Gate Canopy & Header Sign Badge ("GATE IN" / "GATE OUT")
    const canopy = new THREE.Mesh(
      new THREE.BoxGeometry(13.5, 0.85, 6.5),
      new THREE.MeshStandardMaterial({ color: canopyColorHex, roughness: 0.35 })
    );
    canopy.position.set(0, 7.0, -3.5);
    canopy.castShadow = true;
    gateGroup.add(canopy);

    this.createGroundBadge(xPos, zPos - 3.5, titleText, 12.5, 3.2, badgeBgHex, "#ffffff", glowHex, 7.68);

    // Yellow-Black Hazard Zebra Stripes at Gate Threshold (Z = +9.5)
    const zebra = new THREE.Mesh(
      new THREE.PlaneGeometry(18.0, 1.2),
      this.sharedMats.safetyYellow
    );
    zebra.rotation.x = -Math.PI / 2;
    zebra.position.set(0, 0.06, 9.5);
    gateGroup.add(zebra);

    if (isGateIn) {
      // Traffic Light on Gate In
      this.trafficRedMat = new THREE.MeshBasicMaterial({ color: 0xef4444 });
      this.trafficGreenMat = new THREE.MeshBasicMaterial({ color: 0x1e293b });

      const redLamp = new THREE.Mesh(new THREE.SphereGeometry(0.24, 10, 10), this.trafficRedMat);
      redLamp.position.set(-4.2, 5.2, -4.0);
      gateGroup.add(redLamp);

      const greenLamp = new THREE.Mesh(new THREE.SphereGeometry(0.24, 10, 10), this.trafficGreenMat);
      greenLamp.position.set(-4.2, 4.5, -4.0);
      gateGroup.add(greenLamp);

      this.tamperAlarmLight = new THREE.PointLight(0xef4444, 0, 28);
      this.tamperAlarmLight.position.set(0, 9.0, 0);
      gateGroup.add(this.tamperAlarmLight);

      // Automated Boom Barrier at North Exit of Gate In (localZ = -7.4, outside canopy so it never pokes through roof)
      const barrierPedestalIn = new THREE.Mesh(
        new THREE.BoxGeometry(0.45, 1.2, 0.45),
        this.sharedMats.darkSteel
      );
      barrierPedestalIn.position.set(-3.8, 0.6, -7.4);
      gateGroup.add(barrierPedestalIn);

      this.barrierArm = new THREE.Group();
      this.barrierArm.position.set(-3.6, 1.1, -7.4);
      const armBarIn = new THREE.Mesh(
        new THREE.BoxGeometry(4.8, 0.16, 0.16),
        new THREE.MeshStandardMaterial({ color: 0xef4444, roughness: 0.3 })
      );
      armBarIn.position.set(2.4, 0, 0);
      this.barrierArm.add(armBarIn);
      gateGroup.add(this.barrierArm);

      // Painted Stop Line before Gate In Barrier (localZ = -5.6)
      const stopLineIn = new THREE.Mesh(
        new THREE.PlaneGeometry(7.2, 0.48),
        this.sharedMats.roadLineWhite
      );
      stopLineIn.rotation.x = -Math.PI / 2;
      stopLineIn.position.set(0, 0.07, -5.6);
      gateGroup.add(stopLineIn);

      // RFID Laser Beams + Scan Ring
      this.rfidBeams = [];
      [-1.5, 1.5].forEach((bz) => {
        const beamMat = new THREE.MeshBasicMaterial({
          color: 0x10b981,
          transparent: true,
          opacity: 0.0
        });
        const beam = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.05, 8.0, 8), beamMat);
        beam.rotation.z = Math.PI / 2;
        beam.position.set(0, 2.6, bz);
        gateGroup.add(beam);
        this.rfidBeams.push(beam);
      });

      const ringGeo = new THREE.RingGeometry(2.6, 3.1, 32);
      const ringMat = new THREE.MeshBasicMaterial({
        color: 0x38bdf8,
        side: THREE.DoubleSide,
        transparent: true,
        opacity: 0.0
      });
      this.scanRing = new THREE.Mesh(ringGeo, ringMat);
      this.scanRing.rotation.x = -Math.PI / 2;
      this.scanRing.position.set(0, 0.3, 0);
      gateGroup.add(this.scanRing);
    } else {
      // Automated Boom Barrier at South Exit of Gate Out (localZ = +6.2)
      const barrierPedestalOut = new THREE.Mesh(
        new THREE.BoxGeometry(0.45, 1.2, 0.45),
        this.sharedMats.darkSteel
      );
      barrierPedestalOut.position.set(-3.8, 0.6, 6.2);
      gateGroup.add(barrierPedestalOut);

      this.outboundBarrierArm = new THREE.Group();
      this.outboundBarrierArm.position.set(-3.6, 1.15, 6.2);
      const armBarOut = new THREE.Mesh(
        new THREE.BoxGeometry(6.8, 0.18, 0.18),
        new THREE.MeshStandardMaterial({ color: 0x10b981, roughness: 0.3 })
      );
      armBarOut.position.set(3.4, 0, 0);
      this.outboundBarrierArm.add(armBarOut);
      gateGroup.add(this.outboundBarrierArm);

      // Painted Stop Line before Gate Out Barrier (localZ = +4.4)
      const stopLineOut = new THREE.Mesh(
        new THREE.PlaneGeometry(7.2, 0.48),
        this.sharedMats.roadLineWhite
      );
      stopLineOut.rotation.x = -Math.PI / 2;
      stopLineOut.position.set(0, 0.07, 4.4);
      gateGroup.add(stopLineOut);
    }

    this.registerInteractable(canopy, {
      title: `${titleText} & WEIGHBRIDGE`,
      subtitle: "Automated RFID Scanner, E-Seal & Weighbridge",
      details: "Titik konfirmasi identitas kontainer, pembacaan E-Seal, dan validasi berat aktual CEISA 4.0."
    });

    this.scene.add(gateGroup);
    return gateGroup;
  }

  /* ==============================================================
     REALISTIC PRIME-MOVER SEMI-TRAILER TRUCK BUILDER
     ============================================================== */
  createDetailedTruckGroup(cabColorHex, containerColorHex, brandText, hasContainer = true) {
    const truckGroup = new THREE.Group();
    const wheels = [];

    const cabMat = new THREE.MeshStandardMaterial({
      color: cabColorHex,
      roughness: 0.28,
      metalness: 0.4
    });

    // 1. Skeletal Trailer Chassis
    const mainSpine = new THREE.Mesh(
      new THREE.BoxGeometry(1.1, 0.32, 11.6),
      this.sharedMats.darkSteel
    );
    mainSpine.position.set(0, 1.02, 0.0);
    mainSpine.castShadow = true;
    truckGroup.add(mainSpine);

    [-5.4, 0.0, 5.4].forEach((bz) => {
      const bolster = new THREE.Mesh(
        new THREE.BoxGeometry(2.5, 0.22, 0.35),
        this.sharedMats.darkSteel
      );
      bolster.position.set(0, 1.12, bz);
      truckGroup.add(bolster);
    });

    const rearBumper = new THREE.Mesh(
      new THREE.BoxGeometry(2.45, 0.3, 0.24),
      this.sharedMats.chrome
    );
    rearBumper.position.set(0, 0.72, -5.65);
    truckGroup.add(rearBumper);

    [-0.95, 0.95].forEach((tx) => {
      const tail = new THREE.Mesh(
        new THREE.BoxGeometry(0.35, 0.18, 0.1),
        this.sharedMats.taillightOn
      );
      tail.position.set(tx, 0.72, -5.75);
      truckGroup.add(tail);
    });

    // 2. Prime-Mover Tractor Cab at Front (+Z = +6.05 to +8.45, clean +0.45m fifth-wheel gap from container nose at +5.6)
    const tractorFrame = new THREE.Mesh(
      new THREE.BoxGeometry(2.15, 0.4, 3.6),
      this.sharedMats.darkSteel
    );
    tractorFrame.position.set(0, 0.88, 6.75);
    truckGroup.add(tractorFrame);

    const cabBody = new THREE.Mesh(new THREE.BoxGeometry(2.45, 2.25, 2.4), cabMat);
    cabBody.position.set(0, 2.12, 7.25);
    cabBody.castShadow = true;
    truckGroup.add(cabBody);

    const roofFairing = new THREE.Mesh(new THREE.BoxGeometry(2.38, 0.6, 1.75), cabMat);
    roofFairing.position.set(0, 3.5, 6.95);
    roofFairing.rotation.x = 0.22;
    truckGroup.add(roofFairing);

    const windshield = new THREE.Mesh(
      new THREE.BoxGeometry(2.28, 0.9, 0.12),
      this.sharedMats.cabinGlass
    );
    windshield.position.set(0, 2.52, 8.45);
    truckGroup.add(windshield);

    const sideWin = new THREE.Mesh(
      new THREE.BoxGeometry(2.49, 0.82, 1.4),
      this.sharedMats.cabinGlass
    );
    sideWin.position.set(0, 2.52, 7.50);
    truckGroup.add(sideWin);

    const grille = new THREE.Mesh(
      new THREE.BoxGeometry(1.7, 0.9, 0.12),
      this.sharedMats.chrome
    );
    grille.position.set(0, 1.52, 8.46);
    truckGroup.add(grille);

    const frontBumper = new THREE.Mesh(
      new THREE.BoxGeometry(2.5, 0.45, 0.34),
      this.sharedMats.darkSteel
    );
    frontBumper.position.set(0, 0.82, 8.43);
    truckGroup.add(frontBumper);

    [-0.92, 0.92].forEach((hx) => {
      const hl = new THREE.Mesh(
        new THREE.BoxGeometry(0.36, 0.2, 0.12),
        this.sharedMats.headlightOn
      );
      hl.position.set(hx, 1.15, 8.51);
      truckGroup.add(hl);
    });

    // 3. 10 Rotating Wheels (5 Axles)
    const axleZs = [7.4, 5.1, 3.8, -3.55, -4.85];
    axleZs.forEach((az) => {
      const axleGroup = new THREE.Group();
      axleGroup.position.set(0, 0.52, az);

      [-1.1, 1.1].forEach((wx) => {
        const tire = new THREE.Mesh(this.sharedGeos.tireZ, this.sharedMats.tireRubber);
        tire.position.x = wx;
        axleGroup.add(tire);

        const rim = new THREE.Mesh(this.sharedGeos.rimZ, this.sharedMats.wheelRim);
        rim.position.x = wx;
        axleGroup.add(rim);
      });

      truckGroup.add(axleGroup);
      wheels.push(axleGroup);
    });

    // 4. 40ft Container on Trailer
    const cMesh = this.createContainerMesh(containerColorHex, brandText, false);
    cMesh.position.set(0, 2.52, 0);
    cMesh.visible = hasContainer;
    truckGroup.add(cMesh);

    // 5. Mechanical Padlock / Jointech JT701 E-Seal Hardware on Rear Door
    const esealBox = this.createEsealHardwareGroup(!hasContainer);
    esealBox.position.set(0, 2.38, -5.72);
    esealBox.visible = hasContainer;
    truckGroup.add(esealBox);

    return {
      group: truckGroup,
      wheels,
      container: cMesh,
      eseal: esealBox
    };
  }

  buildTruck() {
    // Primary Internal Terminal Truck: Starts on Jalan Transit Internal under STS 01 (X = -32.0, Z = -36.0)
    // Facing West (-Math.PI / 2) along the East-West road so it is 100% aligned with the road & STS crane!
    const built = this.createDetailedTruckGroup(
      0xf8fafc,
      this.scenarioColor,
      this.scenarioBrand,
      false
    );

    this.truck = built.group;
    this.truckWheels = built.wheels;
    this.containerMesh = built.container;
    this.esealMesh = built.eseal;

    const spot = new THREE.SpotLight(0xfef08a, 0, 32, Math.PI / 5, 0.5, 1.5);
    spot.position.set(0, 1.4, 8.65);
    spot.target.position.set(0, 0.2, 18.0);
    this.truck.add(spot);
    this.truck.add(spot.target);
    this.truckHeadlights.push(spot);

    this.esealGlow = new THREE.PointLight(0x10b981, 1.2, 8);
    this.esealGlow.position.set(0, 2.52, -6.0);
    this.esealGlow.visible = false;
    this.truck.add(this.esealGlow);

    this.truck.position.set(-32.0, 0.2, -36.0);
    this.truck.rotation.y = -Math.PI / 2;

    this.registerInteractable(this.truck, {
      title: "HEAD TRUCK INTERNAL — B 9412 PLB",
      subtitle: "Prime-Mover Terminal Tractor • GPS & RFID Equipped",
      details: "Melayani transfer kontainer dermaga (STS), lapangan penumpukan (RTG), dan Gate Pemeriksaan Bea Cukai."
    });

    this.scene.add(this.truck);
  }

  buildExternalTruck() {
    const built = this.createDetailedTruckGroup(
      0xf59e0b,
      this.scenarioColor,
      this.scenarioBrand,
      false
    );

    this.extTruck = built.group;
    this.externalTruckGroup = built.group;
    this.extTruckWheels = built.wheels;
    this.extTruckContainer = built.container;
    this.extTruckEseal = built.eseal;

    this.extTruck.position.set(32.5, 0.2, 54.0);
    this.extTruck.rotation.y = Math.PI;
    this.extTruck.visible = false;

    this.scene.add(this.extTruck);
  }

  /**
   * Builds 5 Ambient Highway Trucks on Jalan Eksternal / Hinterland (Z = +61.2 & Z = +66.2).
   * Properly rotated (+Math.PI/2 Eastbound, -Math.PI/2 Westbound) so containers NEVER sit sideways!
   */
  buildAmbientHighwayTraffic() {
    const specs = [
      { x: -55, z: 60.8, dir: 1, speed: 12.5, cab: 0xf8fafc, col: 0x0284c7, brd: "MAERSK" },
      { x: 45, z: 66.6, dir: -1, speed: 12.5, cab: 0xf59e0b, col: 0xd97706, brd: "HAPAG-LLOYD" }
    ];

    specs.forEach((sp) => {
      const tObj = this.createDetailedTruckGroup(sp.cab, sp.col, sp.brd, true);
      tObj.group.position.set(sp.x, 0.2, sp.z);
      tObj.group.rotation.y = sp.dir > 0 ? Math.PI / 2 : -Math.PI / 2;
      this.scene.add(tObj.group);

      this.highwayTrucks.push({
        group: tObj.group,
        wheels: tObj.wheels,
        dir: sp.dir,
        speed: sp.speed
      });
    });
  }

  /* ==============================================================
     RAYCASTER INTERACTIVITY
     ============================================================== */
  registerInteractable(object3D, info) {
    object3D.userData.interactInfo = info;
    object3D.traverse((child) => {
      if (child.isMesh) {
        child.userData.interactInfo = info;
        if (!this.interactables.includes(child)) {
          this.interactables.push(child);
        }
      }
    });
  }

  unregisterInteractable(object3D) {
    if (!object3D) return;
    const toRemove = new Set();
    object3D.traverse((child) => toRemove.add(child));
    if (Array.isArray(this.interactables) && this.interactables.length) {
      this.interactables = this.interactables.filter((m) => !toRemove.has(m));
    }
    if (Array.isArray(this.esealClickTargets) && this.esealClickTargets.length) {
      this.esealClickTargets = this.esealClickTargets.filter((m) => !toRemove.has(m));
    }
  }

  isObjectVisibleInScene(obj) {
    let cur = obj;
    while (cur) {
      if (!cur.visible) return false;
      if (cur === this.scene) return true;
      cur = cur.parent;
    }
    return false;
  }

  setupInteractivity() {
    if (!this.canvas) return;
    const tooltip = document.getElementById("sim3d-tooltip");

    this.canvas.addEventListener("pointermove", (e) => {
      const rect = this.canvas.getBoundingClientRect();
      this.mouse.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
      this.mouse.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

      this.raycaster.setFromCamera(this.mouse, this.camera);

      // Interactive E-Seal hover cursor when waiting for user to click & lock JT701
      if (this.awaitingEsealUserClick && this.esealClickTargets && this.esealClickTargets.length > 0) {
        const sealHits = this.raycaster.intersectObjects(this.esealClickTargets, false).filter((h) => this.isObjectVisibleInScene(h.object));
        if (sealHits.length > 0) {
          this.canvas.style.cursor = "pointer";
          if (tooltip) {
            tooltip.style.display = "block";
            tooltip.style.left = `${e.clientX - rect.left + 14}px`;
            tooltip.style.top = `${e.clientY - rect.top + 14}px`;
            tooltip.innerHTML = `<div style="font-weight:800;color:#34d399;font-size:12px;">KLIK E-SEAL JT701</div><div style="color:#e2e8f0;font-size:10.5px;">Tekan untuk memasang &amp; mengunci gembok elektronik</div>`;
          }
          return;
        }
      }

      const hits = this.raycaster.intersectObjects(this.interactables, false).filter((h) => this.isObjectVisibleInScene(h.object));

      if (hits.length > 0 && hits[0].object.userData.interactInfo) {
        const info = hits[0].object.userData.interactInfo;
        this.canvas.style.cursor = "pointer";
        if (tooltip) {
          tooltip.style.display = "block";
          tooltip.style.left = `${e.clientX - rect.left + 14}px`;
          tooltip.style.top = `${e.clientY - rect.top + 14}px`;
          tooltip.innerHTML = `
            <div style="font-weight:800;color:#38bdf8;font-size:12px;margin-bottom:2px;">${info.title}</div>
            <div style="font-weight:600;color:#e2e8f0;font-size:11px;margin-bottom:4px;">${info.subtitle}</div>
            <div style="color:#94a3b8;font-size:10.5px;line-height:1.35;">${info.details}</div>
          `;
        }
      } else {
        this.canvas.style.cursor = "grab";
        if (tooltip) tooltip.style.display = "none";
      }
    });

    let _ptrDownPos = null;
    this.canvas.addEventListener("pointerdown", (e) => {
      _ptrDownPos = { x: e.clientX, y: e.clientY };
    });
    this.canvas.addEventListener("pointerup", (e) => {
      if (!this.awaitingEsealUserClick || !_ptrDownPos) return;
      const dist = Math.hypot(e.clientX - _ptrDownPos.x, e.clientY - _ptrDownPos.y);
      _ptrDownPos = null;
      if (dist > 10) return;

      const rect = this.canvas.getBoundingClientRect();
      this.mouse.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
      this.mouse.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
      this.raycaster.setFromCamera(this.mouse, this.camera);
      const sealHits = this.raycaster.intersectObjects(this.esealClickTargets || [], false).filter((h) => {
        let cur = h.object;
        while (cur) {
          if (!cur.visible) return false;
          cur = cur.parent;
        }
        return true;
      });
      if (sealHits.length > 0) {
        this.confirmInteractiveEsealLock();
        return;
      }
      if (this.stickmanAnim && this.stickmanAnim.anchor && this.stickmanAnim.anchor.esealPos && this.camera) {
        const proj = this.stickmanAnim.anchor.esealPos.clone().project(this.camera);
        const sx = (proj.x * 0.5 + 0.5) * rect.width + rect.left;
        const sy = (-proj.y * 0.5 + 0.5) * rect.height + rect.top;
        if (Math.hypot(e.clientX - sx, e.clientY - sy) <= 170) {
          this.confirmInteractiveEsealLock();
        }
      }
    });

    this.canvas.addEventListener("pointerleave", () => {
      if (tooltip) tooltip.style.display = "none";
    });
  }

  /* ==============================================================
     CAMERA PRESETS, CINEMATIC AUTO-FOLLOW, TIME OF DAY & AUDIO
     ============================================================== */
  clampCameraPosition(pos) {
    if (!pos) return pos;
    // Never clip below terminal floor or ocean plane
    if (pos.y < 2.2) pos.y = 2.2;
    // Never clip through buildings (push cleanly above or outside AABB)
    if (this.buildingColliders && this.buildingColliders.length > 0) {
      for (let i = 0; i < this.buildingColliders.length; i++) {
        const b = this.buildingColliders[i];
        if (pos.x > b.minX && pos.x < b.maxX && pos.z > b.minZ && pos.z < b.maxZ && pos.y < b.maxY) {
          pos.y = b.maxY + 1.5;
        }
      }
    }
    return pos;
  }

  transitionCamera(camPos, camTarget, durationMs = 900) {
    if (!this.camera || !this.controls) return;
    const safePos = this.clampCameraPosition(camPos.clone());
    const startPos = this.camera.position.clone();
    const startTarget = this.controls.target.clone();
    this.cameraTransition = {
      elapsed: 0,
      duration: Math.min(1100, Math.max(700, durationMs)),
      startPos,
      endPos: safePos,
      startTarget,
      endTarget: camTarget.clone()
    };
  }

  setCameraFollow(targetName, instant = false) {
    this.cameraFollowTarget = targetName || null;
    if (!targetName) {
      this.syncAutoCamHudButtons();
      return;
    }
    this.cameraPreset = String(targetName).toUpperCase();
    if (!this.autoFollowEnabled || this.manualCameraPaused) {
      this.syncAutoCamHudButtons();
      return;
    }
    const desired = this.computeFollowCameraDesired(targetName);
    if (desired) {
      if (instant) {
        this.cameraTransition = null;
        this.camera.position.copy(this.clampCameraPosition(desired.pos.clone()));
        this.controls.target.copy(desired.target);
        this.controls.update();
      } else {
        this.transitionCamera(desired.pos, desired.target, 850);
      }
    }
    this.syncAutoCamHudButtons();
  }

  computeFollowCameraDesired(targetName) {
    const t = String(targetName || "").toUpperCase();
    const shipYardFallback = new THREE.Vector3(15, 0, -1);

    if (t === "TRUCK" && this.truck) {
      const p = this.truck.position;
      const yaw = this.truck.rotation.y || 0;
      const backX = -Math.sin(yaw);
      const backZ = -Math.cos(yaw);
      const sideX = Math.cos(yaw);
      const sideZ = -Math.sin(yaw);
      const camPos = new THREE.Vector3(
        p.x + backX * 22 + sideX * 9,
        13.5,
        p.z + backZ * 22 + sideZ * 9
      );
      return {
        pos: this.clampCameraPosition(camPos),
        target: new THREE.Vector3(p.x - backX * 2, 3.0, p.z - backZ * 2)
      };
    }

    if (t === "EXT_TRUCK" && this.extTruck) {
      const p = this.extTruck.position;
      const yaw = this.extTruck.rotation.y || 0;
      const backX = -Math.sin(yaw);
      const backZ = -Math.cos(yaw);
      const sideX = Math.cos(yaw);
      const sideZ = -Math.sin(yaw);
      const camPos = new THREE.Vector3(
        p.x + backX * 22 + sideX * 9,
        13.5,
        p.z + backZ * 22 + sideZ * 9
      );
      return {
        pos: this.clampCameraPosition(camPos),
        target: new THREE.Vector3(p.x - backX * 2, 3.0, p.z - backZ * 2)
      };
    }

    if (t === "STS1") {
      return {
        pos: this.clampCameraPosition(new THREE.Vector3(-56, 28, -14)),
        target: new THREE.Vector3(-32, 9.5, -43)
      };
    }

    if (t === "STS2") {
      const sx = this.quayCrane2 ? this.quayCrane2.group.position.x : 32;
      return {
        pos: this.clampCameraPosition(new THREE.Vector3(sx + 24, 28, -12)),
        target: new THREE.Vector3(sx, 9.5, -48)
      };
    }

    if (t === "ACTIVE_RTG" && this.activeRtgCrane && this.activeRtgCrane.group) {
      const p = this.activeRtgCrane.group.position;
      const sideX = p.x >= 0 ? -17 : 17;
      return {
        pos: this.clampCameraPosition(new THREE.Vector3(p.x + sideX, 17.5, p.z + 22)),
        target: new THREE.Vector3(p.x, 5.5, p.z)
      };
    }

    if (t === "RTG1") {
      const p = (this.activeRtgCrane && this.activeRtgCrane.group) ? this.activeRtgCrane.group.position : new THREE.Vector3(-35.0, 0.2, -1.0);
      return {
        pos: this.clampCameraPosition(new THREE.Vector3(p.x - 6.0, 17.5, p.z - 22.5)),
        target: new THREE.Vector3(p.x - 1.5, 5.2, p.z)
      };
    }

    if (t === "RTG2") {
      const p = (this.activeRtgCrane && this.activeRtgCrane.group) ? this.activeRtgCrane.group.position : new THREE.Vector3(35.0, 0.2, -1.0);
      return {
        pos: this.clampCameraPosition(new THREE.Vector3(p.x + 6.0, 17.5, p.z - 22.5)),
        target: new THREE.Vector3(p.x - 1.5, 5.2, p.z)
      };
    }

    if (t === "GATE" || t === "GATE_CLOSEUP") {
      return {
        pos: this.clampCameraPosition(new THREE.Vector3(-44, 12.5, 54)),
        target: new THREE.Vector3(-32.5, 3.2, 40)
      };
    }

    if (t === "GATE02" || t === "GATE02_CLOSEUP") {
      return {
        pos: this.clampCameraPosition(new THREE.Vector3(44, 12.5, 54)),
        target: new THREE.Vector3(32.5, 3.2, 40)
      };
    }

    if (t === "SHIP" && this.shipGroup) {
      const sp = this.shipGroup.position;
      return {
        pos: this.clampCameraPosition(new THREE.Vector3(sp.x - 54, 34, -8)),
        target: new THREE.Vector3(sp.x, 8, sp.z)
      };
    }

    return { pos: new THREE.Vector3(15, 166, 192), target: shipYardFallback };
  }

  toggleAutoFollow() {
    if (this.autoFollowEnabled && this.manualCameraPaused) {
      // Single click when button displays "Auto-Cam: OFF" immediately resumes auto-follow
      this.resumeAutoFollow();
      return this.autoFollowEnabled;
    }
    this.autoFollowEnabled = !this.autoFollowEnabled;
    if (this.autoFollowEnabled) {
      this.manualCameraPaused = false;
      if (this.cameraFollowTarget) {
        this.setCameraFollow(this.cameraFollowTarget, false);
      }
    } else {
      this.cameraTransition = null;
    }
    this.syncAutoCamHudButtons();
    return this.autoFollowEnabled;
  }

  resumeAutoFollow() {
    this.autoFollowEnabled = true;
    this.manualCameraPaused = false;
    const tgt = this.cameraFollowTarget || (this.isExtMoving ? "EXT_TRUCK" : (this.isMoving ? "TRUCK" : "PERSPECTIVE"));
    if (tgt === "PERSPECTIVE") {
      this.setCameraPreset("PERSPECTIVE", false);
    } else {
      this.setCameraFollow(tgt, false);
    }
    this.syncAutoCamHudButtons();
  }

  syncAutoCamHudButtons() {
    const toggleBtn = document.getElementById("btn-cam-autofollow");
    const resumeBtn = document.getElementById("btn-resume-autofollow");
    if (toggleBtn) {
      if (this.autoFollowEnabled && !this.manualCameraPaused) {
        toggleBtn.className = "px-2 py-1 rounded-lg text-[10.5px] font-bold text-cyan-300 bg-cyan-500/20 border border-cyan-500/40 transition flex items-center gap-1";
        toggleBtn.innerHTML = '<i class="fa-solid fa-video text-[9px]"></i><span>Auto-Cam: ON</span>';
      } else {
        toggleBtn.className = "px-2 py-1 rounded-lg text-[10.5px] font-semibold text-slate-400 bg-slate-800/80 border border-slate-700 transition flex items-center gap-1";
        toggleBtn.innerHTML = '<i class="fa-solid fa-video-slash text-[9px]"></i><span>Auto-Cam: OFF</span>';
      }
    }
    if (resumeBtn) {
      const showResume = this.manualCameraPaused && this.autoFollowEnabled;
      resumeBtn.classList.toggle("hidden", !showResume);
    }
  }

  setCameraPreset(presetName, instant = false) {
    if (!this.camera || !this.controls) return;
    const p = String(presetName || "PERSPECTIVE").toUpperCase();
    this.cameraPreset = p;
    this.manualCameraPaused = false;

    // Bind cameraFollowTarget when tracking mobile units, otherwise clear chase lock
    if (p === "TRUCK") {
      this.cameraFollowTarget = this.isExtMoving ? "EXT_TRUCK" : "TRUCK";
    } else {
      this.cameraFollowTarget = null;
    }

    // Update top HUD camera buttons & CCTV label
    const btnMap = {
      MAP: "btn-cam-map",
      PERSPECTIVE: "btn-cam-perspective",
      SHIP: "btn-cam-ship",
      GATE: "btn-cam-gate",
      GATE02: "btn-cam-gate02",
      YARD: "btn-cam-yard",
      WAREHOUSE: "btn-cam-warehouse",
      TRUCK: "btn-cam-truck"
    };
    Object.entries(btnMap).forEach(([key, id]) => {
      const el = document.getElementById(id);
      if (!el) return;
      if (key === p) {
        el.className =
          "px-2 py-1 rounded-lg text-[10.5px] font-bold text-white bg-blue-600 shadow-sm ring-1 ring-blue-400 transition flex items-center gap-1";
      } else {
        el.className =
          "px-2 py-1 rounded-lg text-[10.5px] font-medium text-slate-300 hover:text-white hover:bg-slate-800 transition flex items-center gap-1";
      }
    });

    const cctvLabel = document.getElementById("cctv-label");
    let camPos = new THREE.Vector3(15, 166, 192);
    let camTarget = new THREE.Vector3(15, 0, -1);

    if (p === "MAP" || p === "2D" || p === "TOP") {
      camPos.set(15, 276, -1);
      camTarget.set(15, 0, -1.01);
      if (cctvLabel) cctvLabel.innerText = "[MAP] OVERVIEW DENAH 2D KAWASAN PELABUHAN PLB";
    } else if (p === "SHIP" || p === "QUAY" || p === "STS") {
      camPos.set(-56, 30, -10);
      camTarget.set(-28, 10, -44);
      if (cctvLabel) cctvLabel.innerText = "[REC] CAM-01 DERMAGA & STS GANTRY CRANE";
    } else if (p === "GATE" || p === "RFID") {
      camPos.set(-45, 14, 56);
      camTarget.set(-32.5, 3.2, 40);
      if (cctvLabel) cctvLabel.innerText = "[REC] CAM-02 GATE IN & WEIGHBRIDGE";
    } else if (p === "GATE02") {
      camPos.set(45, 14, 56);
      camTarget.set(32.5, 3.2, 40);
      if (cctvLabel) cctvLabel.innerText = "[REC] CAM-03 GATE OUT & OCR PORTAL";
    } else if (p === "YARD" || p === "RTG") {
      camPos.set(-56, 26, 22);
      camTarget.set(-35, 5.5, -1);
      if (cctvLabel) cctvLabel.innerText = "[REC] CAM-04 CONTAINER YARD BLOCK A & B";
    } else if (p === "WAREHOUSE") {
      camPos.set(52, 24, 10);
      camTarget.set(82, 4, -8);
      if (cctvLabel) cctvLabel.innerText = "[REC] CAM-05 WAREHOUSE PLB & GEDUNG KARANTINA";
    } else if (p === "CUSTOMS") {
      camPos.set(-52, 24, 10);
      camTarget.set(-82, 4, -4);
      if (cctvLabel) cctvLabel.innerText = "[REC] CAM-06 KANTOR OPERASIONAL & WORKSHOP";
    } else if (p === "TRUCK") {
      const desired = this.computeFollowCameraDesired(this.isExtMoving ? "EXT_TRUCK" : "TRUCK");
      if (desired) {
        camPos.copy(desired.pos);
        camTarget.copy(desired.target);
      }
      if (cctvLabel) cctvLabel.innerText = "[REC] CAM-07 CHASE-CAM TRUK REALTIME";
    } else {
      camPos.set(15, 166, 192);
      camTarget.set(15, 0, -1);
      if (cctvLabel) cctvLabel.innerText = "[REC] CAM-01 BIRD'S-EYE 3D LIVE YARD PLB";
    }

    camPos = this.clampCameraPosition(camPos);

    if (instant || p === "MAP" || p === "2D") {
      this.cameraTransition = null;
      this.camera.position.copy(camPos);
      this.controls.target.copy(camTarget);
      this.controls.update();
    } else {
      this.transitionCamera(camPos, camTarget, 900);
    }
    this.syncAutoCamHudButtons();
  }

  resetCamera() {
    this.setCameraPreset("PERSPECTIVE");
  }

  toggleWalkMode() {
    if (this.cameraPreset === "WALK") {
      this.setCameraPreset("PERSPECTIVE");
    } else {
      this.cameraPreset = "WALK";
      this.camera.position.set(0, 4.5, 32);
      this.controls.target.set(0, 4.2, 10);
      this.controls.update();
    }
  }

  setWarehouseLargeDoorOpen(isOpen) {
    if (!this.whLargeDoor) return;
    this.animateProperty(this.whLargeDoor.position, "y", isOpen ? 5.8 : 2.4, 450);
  }

  setWarehouseSmallDoorOpen(isOpen) {
    if (!this.whSmallDoor) return;
    this.animateProperty(this.whSmallDoor.position, "y", isOpen ? 5.0 : 2.0, 450);
  }

  enterDriveMode() { this.driveMode = true; }
  exitDriveMode() { this.driveMode = false; }
  initWeaponAudio() {}
  equipWeapon() { this.weaponEquipped = true; }
  dropWeapon() { this.weaponEquipped = false; }
  reloadWeapon() {}

  setTimeOfDay(mode) {
    const m = String(mode || "DAY").toUpperCase();
    this.timeOfDay = m;

    if (m === "NIGHT") {
      this.scene.background.setHex(0x040b16);
      this.scene.fog.color.setHex(0x040b16);
      this.ambientLight.intensity = 0.25;
      this.hemiLight.intensity = 0.2;
      this.dirLight.intensity = 0.28;
      this.dirLight.color.setHex(0x93c5fd);
      this.yardLights.forEach((l) => (l.intensity = 1.65));
      this.truckHeadlights.forEach((h) => (h.intensity = 2.2));
    } else if (m === "SUNSET") {
      this.scene.background.setHex(0x7c2d12);
      this.scene.fog.color.setHex(0x7c2d12);
      this.ambientLight.intensity = 0.45;
      this.hemiLight.intensity = 0.38;
      this.dirLight.intensity = 0.95;
      this.dirLight.color.setHex(0xf97316);
      this.dirLight.position.set(-110, 52, 65);
      this.yardLights.forEach((l) => (l.intensity = 0.75));
      this.truckHeadlights.forEach((h) => (h.intensity = 1.0));
    } else {
      this.scene.background.setHex(0x0c4a6e);
      this.scene.fog.color.setHex(0x0c4a6e);
      this.ambientLight.intensity = 0.64;
      this.hemiLight.intensity = 0.45;
      this.dirLight.intensity = 1.15;
      this.dirLight.color.setHex(0xfffbeb);
      this.dirLight.position.set(75, 145, 85);
      this.yardLights.forEach((l) => (l.intensity = 0));
      this.truckHeadlights.forEach((h) => (h.intensity = 0));
    }

    // Update active HUD button styling for Day / Sunset / Night
    const todButtons = {
      DAY: { id: "btn-tod-day", active: "w-6 h-6 rounded flex items-center justify-center text-[10.5px] bg-amber-400/20 text-amber-300 ring-1 ring-amber-400/40 transition" },
      SUNSET: { id: "btn-tod-sunset", active: "w-6 h-6 rounded flex items-center justify-center text-[10.5px] bg-orange-500/20 text-orange-300 ring-1 ring-orange-400/40 transition" },
      NIGHT: { id: "btn-tod-night", active: "w-6 h-6 rounded flex items-center justify-center text-[10.5px] bg-sky-500/20 text-sky-300 ring-1 ring-sky-400/40 transition" }
    };
    const inactiveCls = "w-6 h-6 rounded flex items-center justify-center text-[10.5px] text-slate-400 hover:text-white hover:bg-white/[0.06] transition";
    Object.keys(todButtons).forEach((k) => {
      const btn = document.getElementById(todButtons[k].id);
      if (btn) btn.className = (k === m) ? todButtons[k].active : inactiveCls;
    });
  }

  toggleAudioMute() {
    this.audioMuted = !this.audioMuted;
    if (!this.audioMuted && this.audioCtx && this.audioCtx.state === "suspended") {
      this.audioCtx.resume().catch(() => {});
    }
    const txt = document.getElementById("btn-audio-text");
    const icon = document.getElementById("btn-audio-icon");
    if (txt) txt.innerText = this.audioMuted ? "Audio: OFF" : "Audio: ON";
    if (icon) {
      icon.className = this.audioMuted
        ? "fa-solid fa-volume-xmark text-slate-400 text-[11px]"
        : "fa-solid fa-volume-high text-emerald-400 text-[11px]";
    }
    return this.audioMuted;
  }

  playSoundEffect(type) {
    if (this.audioMuted) return;
    try {
      const AudioContextClass = window.AudioContext || window.webkitAudioContext;
      if (!this.audioCtx && AudioContextClass) this.audioCtx = new AudioContextClass();
      if (!this.audioCtx) return;
      if (this.audioCtx.state === "suspended") {
        this.audioCtx.resume().catch(() => {});
      }

      const ctx = this.audioCtx;
      const osc = ctx.createOscillator();
      const gain = ctx.createGain();
      osc.connect(gain);
      gain.connect(ctx.destination);

      const now = ctx.currentTime;
      if (type === "rfid_beep" || type === "gate_open" || type === "ting") {
        osc.type = "sine";
        osc.frequency.setValueAtTime(880, now);
        osc.frequency.setValueAtTime(1320, now + 0.08);
        gain.gain.setValueAtTime(0.06, now);
        gain.gain.exponentialRampToValueAtTime(0.001, now + 0.22);
        osc.start(now);
        osc.stop(now + 0.22);
      } else if (type === "alarm") {
        osc.type = "sawtooth";
        osc.frequency.setValueAtTime(440, now);
        osc.frequency.setValueAtTime(310, now + 0.15);
        gain.gain.setValueAtTime(0.1, now);
        gain.gain.exponentialRampToValueAtTime(0.001, now + 0.35);
        osc.start(now);
        osc.stop(now + 0.35);
      } else if (type === "ship_horn") {
        osc.type = "triangle";
        osc.frequency.setValueAtTime(110, now);
        gain.gain.setValueAtTime(0.1, now);
        gain.gain.exponentialRampToValueAtTime(0.001, now + 0.8);
        osc.start(now);
        osc.stop(now + 0.8);
      }
    } catch (e) {}
  }

  /* ==============================================================
     SCENARIO API METHODS (100% COMPATIBLE WITH APP.JS)
     ============================================================== */
  setScenarioContainerBrand(brandName, colorHex) {
    this.scenarioBrand = brandName || "MAERSK";
    this.scenarioColor =
      colorHex || (this.scenarioBrand === "EVERGREEN" ? 0x059669 : 0x0284c7);

    const matsZ = this.getContainerMaterialSet(this.scenarioColor, this.scenarioBrand, false);
    const matsX = this.getContainerMaterialSet(this.scenarioColor, this.scenarioBrand, true);

    if (this.containerMesh) this.containerMesh.material = matsZ;
    if (this.extTruckContainer) this.extTruckContainer.material = matsZ;
    if (this.quayCrane && this.quayCrane.container) this.quayCrane.container.material = matsX;
    if (this.quayCrane2 && this.quayCrane2.container) this.quayCrane2.container.material = matsX;
    if (this.yardRtg && this.yardRtg.container) this.yardRtg.container.material = matsZ;
    if (this.yardRtg2 && this.yardRtg2.container) this.yardRtg2.container.material = matsZ;
    if (this.shipTargetContainer) this.shipTargetContainer.material = matsX;
    if (this.shipOutboundTargetContainer) this.shipOutboundTargetContainer.material = matsX;
    if (this.yardPlacedContainerA) this.yardPlacedContainerA.material = matsZ;
    if (this.yardPlacedContainerB) this.yardPlacedContainerB.material = matsZ;
  }

  setEsealLockState(state) {
    const s = String(state || "LOCKED").toUpperCase();
    const isMechanical = s.includes("MECH") || s.includes("NONE") || s.includes("UNSEAL") || s.includes("WAIT");
    const isPendingLock = s.includes("PENDING_LOCK") || s.includes("READY_LOCK");
    const isPendingUnlock = s.includes("PENDING_UNLOCK");
    const isPendingClick = isPendingLock || isPendingUnlock;
    const isTamper = s.includes("TAMPER") || s.includes("DANGER");
    const isUnlock = !isMechanical && !isPendingClick && s.includes("UNLOCK");

    const col = isTamper ? 0xef4444 : isPendingClick ? 0xf59e0b : isUnlock ? 0x38bdf8 : 0x10b981;
    const cableCol = isTamper ? 0xef4444 : isPendingClick ? 0xfbbf24 : isUnlock ? 0x38bdf8 : 0xe2e8f0;
    const cableY = isPendingLock || isUnlock ? 0.64 : 0.49;
    const cableRotZ = isTamper ? 0.55 : isUnlock ? 0.20 : 0.0;

    const applyToHw = (hw) => {
      if (!hw || !hw.userData || !hw.userData.esealParts) return;
      const p = hw.userData.esealParts;
      p.mechGroup.visible = isMechanical;
      p.jtGroup.visible = !isMechanical;

      if (p.cable) {
        p.cable.position.y = cableY;
        p.cable.rotation.z = cableRotZ;
        if (p.cable.material) p.cable.material.color.setHex(cableCol);
      }
      if (p.gpsLed && p.gpsLed.material) {
        const gCol = isTamper ? 0xef4444 : 0x38bdf8;
        p.gpsLed.material.color.setHex(gCol);
        p.gpsLed.material.emissive.setHex(gCol);
      }
      if (p.gsmLed && p.gsmLed.material) {
        const sCol = isTamper ? 0xef4444 : isPendingClick ? 0xf59e0b : 0x10b981;
        p.gsmLed.material.color.setHex(sCol);
        p.gsmLed.material.emissive.setHex(sCol);
      }
      if (p.lockLed && p.lockLed.material) {
        p.lockLed.material.color.setHex(col);
        p.lockLed.material.emissive.setHex(col);
      }
      if (p.hitRing) {
        p.hitRing.visible = isPendingClick && this.awaitingEsealUserClick;
      }
    };

    [this.esealMesh, this.extTruckEseal].forEach(applyToHw);
    [this.activeDbYardMesh, this.yardPlacedContainerA, this.yardPlacedContainerB].forEach((yc) => {
      if (yc && yc.userData) applyToHw(yc.userData.esealBox);
    });
    if (this.esealGlow) this.esealGlow.color.setHex(col);
  }

  setGate01TrafficLight(state) {
    if (!this.trafficRedMat || !this.trafficGreenMat) return;
    const s = String(state || "RED").toUpperCase();
    if (s === "GREEN") {
      this.trafficRedMat.color.setHex(0x1e293b);
      this.trafficGreenMat.color.setHex(0x10b981);
    } else {
      this.trafficRedMat.color.setHex(0xef4444);
      this.trafficGreenMat.color.setHex(0x1e293b);
    }
  }

  setBarrierGateOpen(isOpen) {
    this.gateAngleCurrent = isOpen ? 1.5 : 0;
    if (!this.barrierArm) return;
    const targetRotZ = isOpen ? Math.PI / 2.15 : 0;
    this.animateProperty(this.barrierArm.rotation, "z", targetRotZ, 420);
    if (isOpen) {
      this.setGate01TrafficLight("GREEN");
      this.playSoundEffect("gate_open");
    } else {
      this.setGate01TrafficLight("RED");
    }
  }

  setOutboundBarrierOpen(isOpen) {
    this.gateOutAngleCurrent = isOpen ? 1.5 : 0;
    if (!this.outboundBarrierArm) return;
    const targetRotZ = isOpen ? Math.PI / 2.15 : 0;
    this.animateProperty(this.outboundBarrierArm.rotation, "z", targetRotZ, 420);
    if (isOpen) this.playSoundEffect("gate_open");
  }

  setRfidLaser(active, colorHex = 0x10b981) {
    this.rfidBeams.forEach((b) => {
      b.material.color.setHex(colorHex);
      b.material.opacity = active ? 0.85 : 0.0;
    });
    if (active) this.playSoundEffect("rfid_beep");
  }

  setScanning(active, status = "scanning") {
    if (!this.scanRing) return;
    const s = String(status || "").toUpperCase();
    const col = s === "DANGER" ? 0xef4444 : s === "SUCCESS" ? 0x10b981 : 0x38bdf8;
    this.scanRing.material.color.setHex(col);
    this.scanRing.material.opacity = active ? 0.85 : 0.0;
    this.setRfidLaser(active, col);
  }

  triggerGate01TamperAlarm(active = true) {
    this.tamperAlarmActive = Boolean(active);
    if (!active && this.tamperAlarmLight) {
      this.tamperAlarmLight.intensity = 0;
    }
    if (active) {
      this.setScanning(true, "DANGER");
      this.playSoundEffect("alarm");
    }
  }

  setTruckPosition(x, y, z, rotY = null) {
    if (!this.truck) return;
    this.isMoving = false;
    this.truck.position.set(x, (y || 0) + 0.2, z);
    if (rotY !== null && rotY !== undefined) {
      this.truck.rotation.y = rotY;
    }
  }

  setContainerLoaded(loaded, esealState = "LOCKED") {
    if (!this.containerMesh || !this.esealMesh) return;
    this.containerMesh.visible = Boolean(loaded);
    this.esealMesh.visible = Boolean(loaded);
    if (this.esealGlow) this.esealGlow.visible = Boolean(loaded);
    this.setEsealLockState(esealState);
  }

  /**
   * Moves internal truck smoothly along a filleted waypoint path.
   * Supports both (waypoints, callback) and (waypoints, speed, callback)!
   */
  setTruckRoute(waypoints, speedOrCallback = 0.00105, maybeCallback = null) {
    let speed = 0.00105;
    let onComplete = maybeCallback;
    if (typeof speedOrCallback === "function") {
      onComplete = speedOrCallback;
    } else if (typeof speedOrCallback === "number") {
      speed = Math.min(speedOrCallback, 0.00135);
    }

    if (!waypoints || waypoints.length < 2) {
      if (onComplete) onComplete();
      return;
    }

    // Route from Block A (-38.6, -1.0) back to STS 01 (-32.0, -36.0) stays strictly on paved spurs & Transit Road Z=-36
    let pts = waypoints;
    const first = waypoints[0];
    const last = waypoints[waypoints.length - 1];
    if (
      waypoints.length === 3 &&
      Math.abs(first.x - -38.6) < 0.5 &&
      Math.abs(last.x - -32.0) < 0.5 &&
      Math.abs(last.z - -36.0) < 0.5
    ) {
      pts = [
        { x: -38.6, z: -1.0 },
        { x: -38.6, z: -36.0 },
        { x: -16.0, z: -36.0 },
        { x: -32.0, z: -36.0 }
      ];
    }

    const elevatedPts = pts.map((p) => ({ x: p.x, y: 0.2, z: p.z }));
    this.routeCurve = this.buildSmoothFilletCurve(elevatedPts, 3.4, true);
    this.routeCurve.updateArcLengths();
    this.routeProgress = 0;
    this.routeSpeed = speed;
    this.onRouteComplete = onComplete;
    this.isMoving = true;

    const startPt = this.routeCurve.getPointAt(0);
    const startTan = this.routeCurve.getTangentAt(0);
    this.truck.position.copy(startPt);
    if (startTan.lengthSq() > 0.0001) {
      this.truck.rotation.y = Math.atan2(startTan.x, startTan.z);
    }
    this.setCameraFollow("TRUCK", false);
  }

  setExternalTruckRoute(waypoints, speedOrCallback = 0.0011, maybeCallback = null) {
    let speed = 0.0011;
    let onComplete = maybeCallback;
    if (typeof speedOrCallback === "function") {
      onComplete = speedOrCallback;
    } else if (typeof speedOrCallback === "number") {
      speed = Math.min(speedOrCallback, 0.0014);
    }

    if (!waypoints || waypoints.length < 2 || !this.extTruck) {
      if (onComplete) onComplete();
      return;
    }

    this.extTruck.visible = true;
    const elevatedPts = waypoints.map((p) => ({ x: p.x, y: 0.2, z: p.z }));
    this.extRouteCurve = this.buildSmoothFilletCurve(elevatedPts, 3.4, true);
    this.extRouteCurve.updateArcLengths();
    this.extRouteProgress = 0;
    this.extRouteSpeed = speed;
    this.onExtRouteComplete = onComplete;
    this.isExtMoving = true;

    const startPt = this.extRouteCurve.getPointAt(0);
    const startTan = this.extRouteCurve.getTangentAt(0);
    this.extTruck.position.copy(startPt);
    if (startTan.lengthSq() > 0.0001) {
      this.extTruck.rotation.y = Math.atan2(startTan.x, startTan.z);
    }
    this.setCameraFollow("EXT_TRUCK", false);
  }

  /**
   * Ensures a truck waits at the gate stop line until the boom barrier opens >= minRatio (80%).
   */
  waitForBarrierOpen(gateType = "IN", minRatio = 0.8, callback = null) {
    const isOut = String(gateType).toUpperCase() === "OUT";
    const arm = isOut ? this.outboundBarrierArm : this.barrierArm;
    const targetOpenZ = Math.PI / 2.15;
    if (!arm) {
      if (callback) callback();
      return;
    }
    if (isOut) this.setOutboundBarrierOpen(true);
    else this.setBarrierGateOpen(true);

    const currRatio = Math.abs(arm.rotation.z) / targetOpenZ;
    if (currRatio >= minRatio) {
      if (callback) callback();
      return;
    }
    this.barrierWaiters.push({ gateType: isOut ? "OUT" : "IN", minRatio, callback });
  }

  /* ==============================================================
     TIMED CRANE & VESSEL STAGE ANIMATIONS (ZERO TELEPORTING!)
     ============================================================== */
  setSimSpeed(multiplier = 1.0) {
    const m = Number(multiplier);
    if (!isNaN(m) && m > 0) {
      this.simSpeed = m;
    }
  }

  pauseSimulation() {
    this.isPaused = true;
  }

  resumeSimulation() {
    this.isPaused = false;
    if (this.clock) this.clock.getDelta();
  }

  togglePause() {
    if (this.isPaused) this.resumeSimulation();
    else this.pauseSimulation();
    return this.isPaused;
  }

  clearActiveAnimations() {
    this.activeAnimations = [];
    this.barrierWaiters = [];
    this.isMoving = false;
    this.isExtMoving = false;
    this.inTransitContainerNo = null;
    this.routeCurve = null;
    this.extRouteCurve = null;
    this.onRouteComplete = null;
    this.onExtRouteComplete = null;
    // Prevent despawnStickmanAndEffects() from resurrecting truck movement on cleared animation state
    this._resumeTruckMoveAfterStickman = false;
    if (this._pendingTimeouts && this._pendingTimeouts.size > 0) {
      this._pendingTimeouts.forEach((id) => clearTimeout(id));
      this._pendingTimeouts.clear();
    }
    if (this._transientMeshes && this._transientMeshes.length > 0) {
      this._transientMeshes.forEach((m) => {
        if (this.scene && m) this.scene.remove(m);
      });
      this._transientMeshes = [];
    }
    this.despawnStickmanAndEffects();
  }

  animateProperty(targetObj, prop, toVal, durationMs, onDone = null) {
    // Cancel any conflicting active tween on the exact same (targetObj, prop)
    for (let i = this.activeAnimations.length - 1; i >= 0; i--) {
      const a = this.activeAnimations[i];
      if (a && a.targetObj === targetObj && a.prop === prop) {
        this.activeAnimations.splice(i, 1);
      }
    }
    const fromVal = targetObj[prop];
    this.activeAnimations.push({
      targetObj,
      prop,
      startTime: performance.now(),
      elapsed: 0,
      duration: Math.max(50, durationMs),
      update: (t) => {
        const ease = t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
        targetObj[prop] = fromVal + (toVal - fromVal) * ease;
      },
      onDone
    });
  }

  startContainerUnloadAnimation() {
    this.startYardRtgStack("pickup");
  }

  startShipBerthingAndDischarge(onBerthed = null, onDischarged = null, onSubStatus = null) {
    const finalDone = typeof onDischarged === "function" ? onDischarged : onBerthed;
    const berthCallback = typeof onDischarged === "function" ? onBerthed : null;

    if (this.yardPlacedContainerA) this.yardPlacedContainerA.visible = false;

    if (!this.shipGroup) {
      if (onSubStatus) onSubStatus("VESSEL ARRIVED");
      if (berthCallback) berthCallback();
      if (onSubStatus) onSubStatus("UNLOADING");
      this.startQuayCraneDischarge(() => {
        if (onSubStatus) onSubStatus("TRANSFERRED TO TRUCK");
        if (finalDone) finalDone();
      });
      return;
    }

    const alreadyBerthed = Math.abs(this.shipGroup.position.x) < 1.5;
    if (this.shipTargetContainer) this.shipTargetContainer.visible = true;

    this.setTruckPosition(-32.0, 0, -36.0, -Math.PI / 2);
    this.setContainerLoaded(false);

    // Reset STS 01 trolley over quay road before discharging
    if (this.quayCrane) {
      this.quayCrane.container.visible = false;
      this.quayCrane.trolley.position.z = -0.5;
      this.quayCrane.spreader.position.y = -6.0;
      this.quayCrane.cables.scale.y = 5.5;
    }

    if (alreadyBerthed) {
      // Vessel already berthed from multi-container inbound manifest — unload next container directly without teleporting ship!
      if (onSubStatus) onSubStatus("VESSEL BERTHED · UNLOADING");
      if (berthCallback) berthCallback();
      this._scheduleTimeout(() => {
        if (onSubStatus) onSubStatus("UNLOADING");
      }, 250);
      this.setCameraFollow("STS1", false);
      this.startQuayCraneDischarge(() => {
        if (onSubStatus) onSubStatus("TRANSFERRED TO TRUCK");
        if (finalDone) finalDone();
      });
      return;
    }

    this.playSoundEffect("ship_horn");
    this.shipGroup.position.set(-54.0, -0.5, -62.0);

    this.animateProperty(this.shipGroup.position, "x", 0, 3400, () => {
      if (onSubStatus) onSubStatus("VESSEL ARRIVED");
      if (berthCallback) berthCallback();
      this._scheduleTimeout(() => {
        if (onSubStatus) onSubStatus("UNLOADING");
      }, 400);
      this.setCameraFollow("STS1", false);
      this.startQuayCraneDischarge(() => {
        if (onSubStatus) onSubStatus("TRANSFERRED TO TRUCK");
        if (finalDone) finalDone();
      });
    });
    this.setCameraFollow("SHIP", false);
  }

  /**
   * Millimeter-Exact STS 01 Discharge (Deliberate Cinematic Pacing)
   */
  startQuayCraneDischarge(onComplete) {
    const qc = this.quayCrane;
    if (!qc) {
      if (onComplete) onComplete();
      return;
    }

    this.setTruckPosition(-32.0, 0, -36.0, -Math.PI / 2);
    this.setContainerLoaded(false);
    qc.container.visible = false;

    // 1. Slide trolley directly over actual shipTargetContainer at Berth Bay (world Z = -56.6 => local Z = -21.1)
    this.animateProperty(qc.trolley.position, "z", -21.1, 1450, () => {
      // 2. Lower spreader squarely onto roof of shipTargetContainer
      this.animateProperty(qc.spreader.position, "y", -11.20, 1150);
      this.animateProperty(qc.cables.scale, "y", 10.70, 1150, () => {
        this.playSoundEffect("ting");
        this._scheduleTimeout(() => {
          if (this.shipTargetContainer) this.shipTargetContainer.visible = false;
          qc.container.visible = true;

          // 3. Hoist that exact container cleanly above ship coaming
          this.animateProperty(qc.spreader.position, "y", -5.8, 1150);
          this.animateProperty(qc.cables.scale, "y", 5.3, 1150, () => {
            // 4. Glide trolley back over Quayside Transit Road
            this.animateProperty(qc.trolley.position, "z", -0.5, 1600, () => {
              // 5. Lower container onto waiting truck chassis
              this.animateProperty(qc.spreader.position, "y", -21.63, 1250);
              this.animateProperty(qc.cables.scale, "y", 21.13, 1250, () => {
                qc.container.visible = false;
                this.setContainerLoaded(true, "LOCKED");
                this.playSoundEffect("ting");

                // 6. Retract empty spreader up before truck departs
                this.animateProperty(qc.spreader.position, "y", -6.5, 950);
                this.animateProperty(qc.cables.scale, "y", 6.0, 950, () => {
                  if (onComplete) onComplete();
                });
              });
            });
          });
        }, 260);
      });
    });
  }

  /**
   * Deliberate 4.5s X-Ray & RFID Sweeping Laser Curtain Scan at Gate In Weighbridge
   */
  playGateScannerAnimation(mode = "MATCHED", onComplete = null) {
    this.setCameraFollow("GATE_CLOSEUP", false);
    this.setScanning(true, "SCANNING");
    this.playSoundEffect("rfid_beep");

    if (!this.scene) {
      this._scheduleTimeout(() => { if (onComplete) onComplete(); }, 3500);
      return;
    }

    const curtainGeo = new THREE.PlaneGeometry(7.2, 5.4);
    const curtainMat = new THREE.MeshBasicMaterial({
      color: 0x22d3ee,
      transparent: true,
      opacity: 0.45,
      side: THREE.DoubleSide
    });
    const curtain = new THREE.Mesh(curtainGeo, curtainMat);
    curtain.position.set(-32.5, 3.0, 34.5);
    this.scene.add(curtain);
    this._trackTransientMesh(curtain);

    // Slow sweep front-to-back across the 40ft container, then back to center
    this.animateProperty(curtain.position, "z", 46.5, 2100, () => {
      this.playSoundEffect("rfid_beep");
      this.animateProperty(curtain.position, "z", 35.5, 1900, () => {
        this._untrackTransientMesh(curtain);
        const isBad = String(mode).toUpperCase() === "MISMATCH";
        this.setScanning(true, isBad ? "DANGER" : "SUCCESS");
        this._scheduleTimeout(() => {
          if (onComplete) onComplete();
        }, 450);
      });
    });
  }

  /**
   * Resolves exact 3D kinematics for any of the 108 precision WMS yard slots (A1-1..C18-3)
   * across all 6 RTG cranes (RTG-01..RTG-06), Rows 1-2, and Tiers 1-3.
   */
  resolveYardSlotKinematics(slotInput, fallbackCode = "A1-1") {
    const code = (typeof slotInput === "string" ? slotInput : (slotInput && slotInput.slot_code)) || fallbackCode;
    const key = String(code).toUpperCase();
    const coord = (this.yardSlotCoords && this.yardSlotCoords.get(key)) || (this.yardSlotCoords && this.yardSlotCoords.get(fallbackCode)) || {
      slot_code: "A1-1", block: "A", lot: "A1", rtg: "RTG-01", bay: 1, row: 1, tier: 1, x: -46.8, y: 1.54, z: -14.0
    };
    const rtgXByCode = { "RTG-01": -47.0, "RTG-02": -35.0, "RTG-03": -23.0, "RTG-04": 23.0, "RTG-05": 35.0, "RTG-06": 47.0 };
    const rtgCode = coord.rtg || "RTG-01";
    const rtg = (this.rtgByCode && this.rtgByCode[rtgCode]) || this.yardRtg;
    const rtgX = rtgXByCode[rtgCode] ?? (rtg && rtg.group ? rtg.group.position.x : -35.0);
    const laneX = Number((rtgX - 3.6).toFixed(2));
    const stackLocalX = Number((coord.x - rtgX).toFixed(2)); // +0.20 (Row 1) or +3.10 (Row 2)
    const stackSpreaderY = Number((coord.y - 14.28).toFixed(2)); // -12.74 (T1), -10.04 (T2), -7.34 (T3)
    const stackCablesY = Number((Math.abs(stackSpreaderY) - 0.40).toFixed(2)); // 12.34, 9.64, 6.94

    return {
      slotCode: coord.slot_code,
      block: coord.block,
      lot: coord.lot,
      rtgCode,
      rtg,
      rtgX,
      laneX,
      bayZ: coord.z,
      worldX: coord.x,
      worldY: coord.y,
      worldZ: coord.z,
      tier: coord.tier || 1,
      row: coord.row || 1,
      stackLocalX,
      stackSpreaderY,
      stackCablesY
    };
  }

  /**
   * Resolves exact 3D kinematics for any of the 8 precision Vessel Deck Slots (BAY1-S1..BAY2-S4)
   * under STS-02 (quay crane slides along X between +19.2 and +32.0; trolley slides along Z -31.9..-21.1).
   */
  resolveVesselSlotKinematics(vesselSlotCode = "BAY2-S3") {
    const code = String(vesselSlotCode || "BAY2-S3").toUpperCase();
    const m = code.match(/BAY([12])-S([1-4])/);
    const bayNo = m ? Number(m[1]) : 2;
    const rowNo = m ? Number(m[2]) : 3;
    const worldX = bayNo === 1 ? 19.2 : 32.0;
    const shipRowsZ = [-5.4, -1.8, 1.8, 5.4];
    const worldZ = Number((-62.0 + shipRowsZ[rowNo - 1]).toFixed(2)); // -67.4, -63.8, -60.2, -56.6
    const localZ = Number((worldZ - (-35.5)).toFixed(2)); // -31.9, -28.3, -24.7, -21.1
    const worldY = 7.7; // Ship Deck Tier 1 (shipGroup.y=-0.5 + local y=8.2)
    const deckSpreaderY = Number((worldY - 24.35).toFixed(2)); // -16.65
    const deckCablesY = Number((Math.abs(deckSpreaderY) - 0.50).toFixed(2)); // 16.15

    return {
      slotCode: `BAY${bayNo}-S${rowNo}`,
      bayNo,
      rowNo,
      worldX,
      worldY,
      worldZ,
      localZ,
      deckSpreaderY,
      deckCablesY
    };
  }

  /**
   * Helper: Builds clean orthogonal approach waypoints from Gate-In (-32.5, startZ) into any RTG laneX, bayZ
   * (100% forward-only, zero diagonal clipping through containers or RTG legs!).
   */
  buildGateInToYardLaneRoute(laneX, bayZ, startZ = 40.5) {
    const pts = [{ x: -32.5, z: startZ }];
    if (Math.abs(laneX - (-32.5)) < 1.5) {
      pts.push({ x: laneX, z: bayZ });
    } else {
      pts.push({ x: -32.5, z: 31.0 });
      pts.push({ x: laneX, z: 31.0 });
      pts.push({ x: laneX, z: bayZ });
    }
    return pts;
  }

  /**
   * Executes a millimeter-exact 6-RTG stacking or pickup job:
   * 1. Smoothly drives RTG gantry along Z to target Bay (-14.0, -1.0, +12.0)
   * 2. Moves trolley to Row 1 (+0.2) / Row 2 (+3.1) & Truck Lane (-3.6)
   * 3. Lowers spreader to exact Tier 1 (-12.74) / Tier 2 (-10.04) / Tier 3 (-7.34)
   * 4. Guards against duplicate ghost containers via this.inTransitContainerNo
   */
  executeRtgJob(slotInput, mode = "stack", opts = {}, onComplete = null) {
    const fallback = (opts && opts.fallbackSlot) || "A1-1";
    const kin = this.resolveYardSlotKinematics(slotInput, fallback);
    const rtg = kin.rtg;
    if (!rtg) {
      if (onComplete) onComplete(kin);
      return;
    }

    const useExtTruck = Boolean(opts && opts.targetTruck === "EXT");
    const containerNo = (opts && opts.containerNo) ? String(opts.containerNo).toUpperCase() : null;
    const sealStateAfter = (opts && opts.sealState) ? opts.sealState : "LOCKED";

    this.activeRtgCrane = rtg;
    this.highlightYardLot(kin.lot);
    this.setCameraFollow("ACTIVE_RTG", false);

    // Sync RTG carried container material to active container color & label
    if (rtg.container) {
      const cBrand = containerNo || this.scenarioBrand;
      rtg.container.material = this.getContainerMaterialSet(this.scenarioColor, cBrand, false);
    }

    const truckLocalX = -3.6;
    const hoistSafeY = -2.6;
    const hoistSafeCables = 2.2;

    // Immediately guard against ghost/double-render & retract spreader clear of all 3-tier stacks BEFORE gantry translates!
    if (mode === "stack" && containerNo) {
      this.inTransitContainerNo = containerNo;
      if (typeof window !== "undefined" && window.INITIAL_DB_DATA) {
        this.syncYardFromDatabase(window.INITIAL_DB_DATA.yardSlots || [], window.INITIAL_DB_DATA.containers || [], containerNo);
      }
    }
    if (this.yardPlacedContainerA) this.yardPlacedContainerA.visible = false;
    if (this.yardPlacedContainerB) this.yardPlacedContainerB.visible = false;
    if (rtg.spreader && rtg.spreader.position.y < hoistSafeY - 0.1) {
      rtg.spreader.position.y = hoistSafeY;
      if (rtg.cables) rtg.cables.scale.y = hoistSafeCables;
    }

    // Step 1: Drive RTG Gantry along Z-axis to exact Bay Z (spreader safely above Tier 3!)
    const currZ = rtg.group.position.z;
    const travelMs = Math.abs(kin.bayZ - currZ) < 0.15 ? 250 : Math.min(2400, Math.max(650, Math.abs(kin.bayZ - currZ) * 85));

    this.animateProperty(rtg.group.position, "z", kin.bayZ, travelMs, () => {
      if (mode === "stack") {
        if (containerNo) this.inTransitContainerNo = containerNo;
        this.animateProperty(rtg.trolley.position, "x", truckLocalX, 850, () => {
          this.animateProperty(rtg.spreader.position, "y", -11.56, 950);
          this.animateProperty(rtg.cables.scale, "y", 11.16, 950, () => {
            if (useExtTruck) {
              if (this.extTruckContainer) this.extTruckContainer.visible = false;
              if (this.extTruckEseal) this.extTruckEseal.visible = false;
            } else {
              this.setContainerLoaded(false);
            }
            rtg.container.visible = true;
            this.playSoundEffect("ting");

            this.animateProperty(rtg.spreader.position, "y", hoistSafeY, 950);
            this.animateProperty(rtg.cables.scale, "y", hoistSafeCables, 950, () => {
              this.animateProperty(rtg.trolley.position, "x", kin.stackLocalX, 1050, () => {
                this.animateProperty(rtg.spreader.position, "y", kin.stackSpreaderY, 950);
                this.animateProperty(rtg.cables.scale, "y", kin.stackCablesY, 950, () => {
                  rtg.container.visible = false;
                  this.inTransitContainerNo = null;
                  if (typeof window !== "undefined" && window.INITIAL_DB_DATA) {
                    this.syncYardFromDatabase(window.INITIAL_DB_DATA.yardSlots || [], window.INITIAL_DB_DATA.containers || [], containerNo);
                  }
                  this.playSoundEffect("ting");

                  this.animateProperty(rtg.spreader.position, "y", hoistSafeY, 800);
                  this.animateProperty(rtg.cables.scale, "y", hoistSafeCables, 800, () => {
                    if (onComplete) onComplete(kin);
                  });
                });
              });
            });
          });
        });
      } else {
        // Mode === "pickup": Lift container from exact Lot/Row/Tier onto waiting truck chassis
        this.animateProperty(rtg.trolley.position, "x", kin.stackLocalX, 850, () => {
          this.animateProperty(rtg.spreader.position, "y", kin.stackSpreaderY, 950);
          this.animateProperty(rtg.cables.scale, "y", kin.stackCablesY, 950, () => {
            if (containerNo) {
              this.inTransitContainerNo = containerNo;
              if (typeof window !== "undefined" && window.INITIAL_DB_DATA) {
                this.syncYardFromDatabase(window.INITIAL_DB_DATA.yardSlots || [], window.INITIAL_DB_DATA.containers || [], containerNo);
              }
            }
            if (this.yardPlacedContainerA) this.yardPlacedContainerA.visible = false;
            if (this.yardPlacedContainerB) this.yardPlacedContainerB.visible = false;
            rtg.container.visible = true;
            this.playSoundEffect("ting");

            this.animateProperty(rtg.spreader.position, "y", hoistSafeY, 950);
            this.animateProperty(rtg.cables.scale, "y", hoistSafeCables, 950, () => {
              this.animateProperty(rtg.trolley.position, "x", truckLocalX, 1050, () => {
                this.animateProperty(rtg.spreader.position, "y", -11.56, 950);
                this.animateProperty(rtg.cables.scale, "y", 11.16, 950, () => {
                  rtg.container.visible = false;
                  if (useExtTruck) {
                    if (this.extTruckContainer) this.extTruckContainer.visible = true;
                    if (this.extTruckEseal) this.extTruckEseal.visible = true;
                  } else {
                    this.setContainerLoaded(true, sealStateAfter);
                  }
                  this.playSoundEffect("ting");

                  this.animateProperty(rtg.spreader.position, "y", hoistSafeY, 800);
                  this.animateProperty(rtg.cables.scale, "y", hoistSafeCables, 800, () => {
                    if (onComplete) onComplete(kin);
                  });
                });
              });
            });
          });
        });
      }
    });
  }

  /**
   * Millimeter-Exact Dynamic RTG Stacking & Pickup across all 6 RTGs & 108 precision WMS slots
   */
  startYardRtgStack(modeOrCallback = "stack", maybeCallback = null, slotInput = null, opts = {}) {
    let mode = "stack";
    let onComplete = maybeCallback;
    let slotRef = slotInput;
    let extraOpts = opts || {};

    if (typeof modeOrCallback === "function") {
      onComplete = modeOrCallback;
    } else if (typeof modeOrCallback === "string") {
      mode = modeOrCallback;
    } else if (modeOrCallback && typeof modeOrCallback === "object") {
      mode = modeOrCallback.mode || "stack";
      slotRef = modeOrCallback.slotCode || modeOrCallback.slot || slotInput;
      extraOpts = modeOrCallback;
      if (typeof maybeCallback === "function") onComplete = maybeCallback;
    }

    this.executeRtgJob(slotRef || "A1-1", mode, extraOpts, onComplete);
  }

  startExternalTruckOutbound(onGateOrComplete = null, maybeComplete = null, opts = {}) {
    const hasTwoCallbacks = typeof maybeComplete === "function";
    const onGateReached = hasTwoCallbacks ? onGateOrComplete : null;
    const onComplete = hasTwoCallbacks ? maybeComplete : onGateOrComplete;

    if (!this.extTruck) {
      if (onGateReached) onGateReached();
      if (onComplete) onComplete();
      return;
    }

    const slotCode = (opts && opts.slotCode) || "A1-1";
    const containerNo = (opts && opts.containerNo) || null;
    const kin = this.resolveYardSlotKinematics(slotCode, "A1-1");

    this.extTruck.visible = true;
    this.extTruckContainer.visible = false;
    this.extTruckEseal.visible = false;
    this.setBarrierGateOpen(false);
    this.setOutboundBarrierOpen(false);

    // Yield westbound highway traffic so incoming external TMS truck never collides at Z=+66.6
    if (this.highwayTrucks && this.highwayTrucks.length > 0) {
      this.highwayTrucks.forEach((ht) => {
        if (ht.dir < 0 && ht.group.position.x > -48) {
          ht.group.position.x = -88;
        }
      });
    }

    const approachGateIn = [
      { x: 84.0, z: 66.6 },
      { x: -32.5, z: 66.6 },
      { x: -32.5, z: 42.5 }
    ];

    this.setExternalTruckRoute(approachGateIn, 0.00125, () => {
      this.waitForBarrierOpen("IN", 0.8, () => {
        // 100% forward orthogonal route into exact target RTG transfer lane (laneX, bayZ)
        const enterToTargetLot = this.buildGateInToYardLaneRoute(kin.laneX, kin.bayZ, 42.5);
        this.setExternalTruckRoute(enterToTargetLot, 0.0012, () => {
          this.setBarrierGateOpen(false);
          // Dynamic 6-RTG pickup from exact (worldX, worldY, worldZ) onto External TMS Truck!
          this.executeRtgJob(kin.slotCode, "pickup", { targetTruck: "EXT", containerNo }, () => {
            // 100% forward North exit -> Spine -> Gate Out (zero 180° U-turn!)
            const toGateOut = [
              { x: kin.laneX, z: kin.bayZ },
              { x: kin.laneX, z: -36.0 },
              { x: 0.0, z: -36.0 },
              { x: 0.0, z: 31.0 },
              { x: 32.5, z: 31.0 },
              { x: 32.5, z: 36.8 }
            ];

            this.setExternalTruckRoute(toGateOut, 0.0011, () => {
              this.setCameraFollow("GATE02_CLOSEUP", false);
              if (onGateReached) onGateReached();

              this._scheduleTimeout(() => {
                if (this.highwayTrucks && this.highwayTrucks.length > 0) {
                  this.highwayTrucks.forEach((ht) => {
                    if (ht.dir > 0 && ht.group.position.x > -30 && ht.group.position.x < 88) {
                      ht.group.position.x = -90;
                    }
                  });
                }
                this.waitForBarrierOpen("OUT", 0.8, () => {
                  const exitHighway = [
                    { x: 32.5, z: 36.8 },
                    { x: 32.5, z: 60.8 },
                    { x: 92.0, z: 60.8 }
                  ];
                  this.setExternalTruckRoute(exitHighway, 0.0012, () => {
                    this.setOutboundBarrierOpen(false);
                    this.extTruck.visible = false;
                    this.inTransitContainerNo = null;
                    this.setCameraFollow(null);
                    if (onComplete) onComplete();
                  });
                });
              }, 1250);
            });
          });
        });
      });
    });
  }

  startOutboundStage1Stuffing(onComplete) {
    if (this.yardPlacedContainerB) this.yardPlacedContainerB.visible = false;
    if (this.shipOutboundTargetContainer) this.shipOutboundTargetContainer.visible = false;
    this.despawnStickmanAndEffects();

    // Yield nearby westbound ambient traffic so incoming outbound truck NEVER overlaps/clips other trucks
    if (this.highwayTrucks && this.highwayTrucks.length > 0) {
      this.highwayTrucks.forEach((ht) => {
        if (ht.dir < 0 && ht.group.position.x > 25) {
          ht.group.position.x = -82;
        }
      });
    }

    // Outbound Tahap 1 sesuai Transkrip Dosen: Barang & truk dari LUAR (Westbound Z=+66.6)
    // Datang hanya dengan gembok mekanis biasa (MECHANICAL) — BELUM ada E-Seal JT701!
    this.setTruckPosition(84.0, 0, 66.6, -Math.PI / 2);
    this.setContainerLoaded(true, "MECHANICAL");
    this.setCameraFollow("TRUCK", false);

    this._scheduleTimeout(() => {
      if (onComplete) onComplete();
    }, 650);
  }

  startOutboundStage3GateIn(tamperedOrCallback = false, maybeCallback = null, opts = {}) {
    let isTampered = false;
    let onComplete = maybeCallback;
    if (typeof tamperedOrCallback === "function") {
      onComplete = tamperedOrCallback;
    } else {
      isTampered = Boolean(tamperedOrCallback);
    }

    // Default Outbound arrives on dedicated outer Westbound Highway Lane (Z=+66.6)
    const fromHinterland = opts && typeof opts.fromHinterland === "boolean" ? opts.fromHinterland : true;
    this.setBarrierGateOpen(false);
    this.setGate01TrafficLight("RED");

    const routeToGateIn = fromHinterland
      ? [
          { x: 84.0, z: 66.6 },
          { x: -32.5, z: 66.6 },
          { x: -32.5, z: 40.5 }
        ]
      : [
          { x: 69.5, z: -14.0 },
          { x: 69.5, z: 31.0 },
          { x: -32.5, z: 31.0 },
          { x: -69.5, z: 31.0 },
          { x: -69.5, z: 49.0 },
          { x: -32.5, z: 49.0 },
          { x: -32.5, z: 40.5 }
        ];

    // Slow deliberate drive from Hinterland toward Gate-In Stop Line (auto-cam Chase-Cam follows!)
    this.setTruckRoute(routeToGateIn, 0.00105, () => {
      this.setTruckPosition(-32.5, 0, 40.5, Math.PI);
      if (isTampered) {
        this.setContainerLoaded(true, "TAMPER");
        this.triggerGate01TamperAlarm(true);
        if (onComplete) onComplete();
      } else {
        // Deliberate 4.5s X-Ray & RFID sweeping portal scan before decision checkpoint!
        this.playGateScannerAnimation("MATCHED", () => {
          this.setScanning(true, "SUCCESS");
          this.setBarrierGateOpen(true);
          this.setContainerLoaded(true, "MECHANICAL");
          if (onComplete) onComplete();
        });
      }
    });
  }

  startOutboundStage4YardDropoff(onComplete, opts = {}) {
    this.triggerGate01TamperAlarm(false);
    this.setScanning(false);

    const isQuarantine = Boolean(opts && opts.quarantine);
    const targetSlot = (opts && opts.slotCode) || (isQuarantine ? "B1-1" : "C1-1");
    const containerNo = (opts && opts.containerNo) || null;
    const kin = this.resolveYardSlotKinematics(targetSlot, isQuarantine ? "B1-1" : "C1-1");

    // Wait at Gate In Stop Line until boom barrier opens >= 80% before entering terminal road
    this.waitForBarrierOpen("IN", 0.8, () => {
      const routeToLot = this.buildGateInToYardLaneRoute(kin.laneX, kin.bayZ, 40.5);

      this.setTruckRoute(routeToLot, 0.0011, () => {
        this.setBarrierGateOpen(false);
        this.executeRtgJob(kin.slotCode, "stack", {
          targetTruck: "MAIN",
          containerNo,
          sealState: opts && opts.sealState ? opts.sealState : "MECHANICAL"
        }, () => {
          // 100% forward North exit out of RTG lane (zero U-turn!) so empty external truck clears the yard lane
          const exitForwardNorth = [
            { x: kin.laneX, z: kin.bayZ },
            { x: kin.laneX, z: -36.0 },
            { x: 0.0, z: -36.0 },
            { x: 0.0, z: 31.0 },
            { x: 32.5, z: 31.0 }
          ];
          this.setTruckRoute(exitForwardNorth, 0.00135, () => {
            this.setCameraFollow("ACTIVE_RTG", false);
          });
          if (onComplete) onComplete();
        });
      });
    });
  }

  /**
   * Routes truck physically on paved roads to Quarantine / Block B when anomaly/Jalur Merah/Mismatch occurs.
   */
  routeTruckToQuarantineBlockB(onComplete = null, opts = {}) {
    const targetSlot = (opts && opts.slotCode) || "B1-1";
    const containerNo = (opts && opts.containerNo) || null;
    this.startOutboundStage4YardDropoff(onComplete, { quarantine: true, slotCode: targetSlot, containerNo });
  }

  /**
   * Outbound Stage 5 Ship Loading — 100% FORWARD-ONLY (ZERO 180° U-TURN!):
   * 1. INTERNAL_YARD Head Truck drives from Pool Dermaga (0, -36) -> (laneX, -36) -> South into RTG lane (laneX, bayZ)
   * 2. Assigned RTG (RTG-04/05/06) glides to bayZ, picks container from exact Row 1/2 & Tier 1-3 onto truck
   * 3. Loaded truck continues STRAIGHT FORWARD South -> (laneX, 31) -> (0, 31) -> (0, -36) -> (vsKin.worldX, -36) facing East (+X)!
   * 4. Simultaneously, STS-02 glides along quay rails to vsKin.worldX (+19.2 BAY1 or +32.0 BAY2)
   * 5. STS-02 lifts from truck, glides trolley to exact localZ (-31.9..-21.1 under 47m boom!), lowers to Deck Tier 1 (-16.65),
   *    keeps container persistently seated on BAY*, blows ship horn, and keeps vessel berthed for multi-container loading!
   */
  startOutboundStage5ShipLoading(onComplete, opts = {}) {
    if (this.shipGroup) this.shipGroup.position.set(0, -0.5, -62.0);
    const yardSlotCode = (opts && opts.yardSlotCode) || "C1-1";
    const vesselSlotCode = (opts && opts.vesselSlotCode) || "BAY2-S3";
    const containerNo = (opts && opts.containerNo) || null;

    const kin = this.resolveYardSlotKinematics(yardSlotCode, "C1-1");
    const vsKin = this.resolveVesselSlotKinematics(vesselSlotCode);
    const qc2 = this.quayCrane2;

    this.setEsealLockState("LOCKED");
    this.setContainerLoaded(false);

    // 1. INTERNAL_YARD Head Truck enters from Pool Dermaga -> North Transit -> South into RTG lane (100% forward!)
    this.setTruckPosition(0.0, 0, -36.0, Math.PI / 2);
    this.setCameraFollow("TRUCK", false);

    // Simultaneously start sliding STS-02 along the quay rails toward vsKin.worldX (BAY1=+19.2, BAY2=+32.0)
    if (qc2) {
      qc2.trolley.position.z = -0.5;
      qc2.spreader.position.y = -6.5;
      qc2.cables.scale.y = 6.0;
      const stsTravelMs = Math.max(700, Math.abs(vsKin.worldX - qc2.group.position.x) * 90);
      this.animateProperty(qc2.group.position, "x", vsKin.worldX, stsTravelMs);
    }

    const approachYardFromNorth = [
      { x: 0.0, z: -36.0 },
      { x: kin.laneX, z: -36.0 },
      { x: kin.laneX, z: kin.bayZ }
    ];

    this.setTruckRoute(approachYardFromNorth, 0.00125, () => {
      // 2. Dynamic RTG pickup from exact Blok C lot/row/tier onto waiting INTERNAL_YARD truck
      this.executeRtgJob(kin.slotCode, "pickup", { targetTruck: "MAIN", containerNo, sealState: "LOCKED" }, () => {
        // 3. Continue STRAIGHT FORWARD South -> Collector -> Central Spine -> North Transit -> directly under STS-02 facing East (+X)!
        const routeToSTS02 = [
          { x: kin.laneX, z: kin.bayZ },
          { x: kin.laneX, z: 31.0 },
          { x: 0.0, z: 31.0 },
          { x: 0.0, z: -36.0 },
          { x: vsKin.worldX, z: -36.0 }
        ];

        this.setTruckRoute(routeToSTS02, 0.00115, () => {
          this.setCameraFollow("STS2", false);
          if (!qc2) {
            this.inTransitContainerNo = null;
            if (onComplete) onComplete();
            return;
          }

          // Sync STS-02 lifted container material to real container number & brand color
          if (qc2.container) {
            qc2.container.material = this.getContainerMaterialSet(this.scenarioColor, containerNo || this.scenarioBrand, true);
          }

          // 4. Ensure STS-02 is aligned at vsKin.worldX, lower spreader to truck (-21.63)
          const alignMs = Math.abs(vsKin.worldX - qc2.group.position.x) > 0.1 ? 500 : 120;
          this.animateProperty(qc2.group.position, "x", vsKin.worldX, alignMs, () => {
            this.animateProperty(qc2.spreader.position, "y", -21.63, 1100);
            this.animateProperty(qc2.cables.scale, "y", 21.13, 1100, () => {
              this.setContainerLoaded(false);
              qc2.container.visible = true;
              this.playSoundEffect("ting");

              // 5. Hoist container up to safe clear height (-5.8)
              this.animateProperty(qc2.spreader.position, "y", -5.8, 1150);
              this.animateProperty(qc2.cables.scale, "y", 5.3, 1150, () => {
                // 6. Glide trolley along 47m boom to exact Ship Row localZ (-31.9 S1 .. -21.1 S4)
                const trolleyMs = Math.max(950, Math.abs(vsKin.localZ - qc2.trolley.position.z) * 55);
                this.animateProperty(qc2.trolley.position, "z", vsKin.localZ, trolleyMs, () => {
                  // 7. Lower millimeter-exact onto Ship Deck Tier 1 (spreaderY = -16.65, cables = 16.15)
                  this.animateProperty(qc2.spreader.position, "y", vsKin.deckSpreaderY, 1050);
                  this.animateProperty(qc2.cables.scale, "y", vsKin.deckCablesY, 1050, () => {
                    qc2.container.visible = false;
                    this.inTransitContainerNo = null;
                    const bayMesh = this.shipOutboundBayMeshes && this.shipOutboundBayMeshes.get(vsKin.slotCode);
                    if (bayMesh) {
                      bayMesh.material = this.getContainerMaterialSet(this.scenarioColor, containerNo || this.scenarioBrand, true);
                      bayMesh.visible = true;
                    }
                    this.playSoundEffect("ting");

                    this.animateProperty(qc2.spreader.position, "y", -6.5, 850);
                    this.animateProperty(qc2.cables.scale, "y", 6.0, 850, () => {
                      // Blow confirmation horn & keep vessel berthed so next export container can load onto other BAY slots!
                      this.playSoundEffect("ship_horn");
                      this.setCameraFollow("SHIP", false);
                      // Empty INTERNAL_YARD truck returns neatly to Pool Dermaga
                      this.setTruckRoute([
                        { x: vsKin.worldX, z: -36.0 },
                        { x: 58.0, z: -36.0 }
                      ], 0.0014, () => {
                        this.setCameraFollow(null);
                      });
                      this._scheduleTimeout(() => {
                        if (onComplete) onComplete();
                      }, 900);
                    });
                  });
                });
              });
            });
          });
        });
      });
    });
  }

  /**
   * Explicit "Berangkatkan Kapal" (Sail Vessel) animation:
   * Vessel sounds horn, sails smoothly East out of Berth 01, empties the 8 deck bays, and berths empty for next voyage.
   */
  sailVesselAnimation(onComplete = null) {
    if (!this.shipGroup) {
      if (onComplete) onComplete();
      return;
    }
    this.setCameraFollow("SHIP", false);
    this.playSoundEffect("ship_horn");
    this.animateProperty(this.shipGroup.position, "x", 96.0, 3000, () => {
      if (this.shipOutboundBayMeshes) {
        this.shipOutboundBayMeshes.forEach((m) => { m.visible = false; });
      }
      this.shipGroup.position.x = -88.0;
      this.animateProperty(this.shipGroup.position, "x", 0.0, 2200, () => {
        this.setCameraFollow(null);
        if (onComplete) onComplete();
      });
    });
  }

  /* ==============================================================
     ARTICULATED 3D INSPECTOR STICKMAN & MACRO E-SEAL ANIMATOR
     ============================================================== */
  despawnStickmanAndEffects() {
    this.stickmanAnim = null;
    this.awaitingEsealUserClick = false;
    const promptEl = document.getElementById("eseal-click-prompt");
    if (promptEl) promptEl.classList.add("hidden");
    this.stickmanJointState = null;
    if (this.stickmanGroup && this.scene) {
      this.scene.remove(this.stickmanGroup);
    }
    this.stickmanGroup = null;
    this.stickmanParts = null;

    if (this.sparkParticles && this.sparkParticles.length > 0 && this.scene) {
      this.sparkParticles.forEach((p) => this.scene.remove(p.mesh));
      this.sparkParticles = [];
    }

    if (this._resumeTruckMoveAfterStickman) {
      this._resumeTruckMoveAfterStickman = false;
      this.isMoving = true;
    }
  }

  createStickmanInspector(mode = "INSPECT") {
    this.despawnStickmanAndEffects();
    const m = String(mode).toUpperCase();
    const isTamper = m === "TAMPER";
    const isSeal = m === "SEAL";
    const isUnseal = m === "UNSEAL";

    const group = new THREE.Group();
    // Authentic Indonesian Bea Cukai Uniform (Matching Reference Image 2):
    // Dark Navy Shirt & Trousers + High-Vis Lime-Yellow Reflective Safety Vest + Navy Tactical Cap
    const navyUniformMat = new THREE.MeshStandardMaterial({ color: 0x111c33, roughness: 0.62 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.68 });
    const bootMat = new THREE.MeshStandardMaterial({ color: 0x161a20, roughness: 0.48 });
    const vestMat = new THREE.MeshStandardMaterial({
      color: isTamper ? 0xdc2626 : 0xcde82a,
      emissive: isTamper ? 0x7f1d1d : 0x65a30d,
      emissiveIntensity: 0.24,
      roughness: 0.46
    });
    const reflectMat = new THREE.MeshStandardMaterial({
      color: 0xe2e8f0,
      emissive: 0x94a3b8,
      emissiveIntensity: 0.25,
      roughness: 0.25,
      metalness: 0.55
    });
    const goldMat = new THREE.MeshStandardMaterial({ color: 0xeab308, roughness: 0.35, metalness: 0.5 });
    const skinMat = new THREE.MeshStandardMaterial({ color: 0xdca778, roughness: 0.54 });
    const capMat = new THREE.MeshStandardMaterial({ color: isTamper ? 0x1e293b : 0x13203b, roughness: 0.52 });

    // Subtle Ground Position Ring
    const haloGeo = new THREE.RingGeometry(0.42, 0.66, 24);
    haloGeo.rotateX(-Math.PI / 2);
    const haloMat = new THREE.MeshBasicMaterial({
      color: isTamper ? 0xf43f5e : isSeal ? 0x34d399 : 0x38bdf8,
      side: THREE.DoubleSide,
      transparent: true,
      opacity: 0.65
    });
    const footRing = new THREE.Mesh(haloGeo, haloMat);
    footRing.position.set(0, 0.03, 0);
    group.add(footRing);

    // Pelvis / Hips root for fluid double-frequency walk bounce & upper-body counter-rotation
    const hipsGroup = new THREE.Group();
    hipsGroup.position.set(0, 0.98, 0);
    group.add(hipsGroup);

    const mkSegLeg = (hipX) => {
      const hip = new THREE.Group();
      hip.position.set(hipX, 0, 0);
      const thigh = new THREE.Mesh(new THREE.CylinderGeometry(0.088, 0.075, 0.48, 12), pantsMat);
      thigh.position.y = -0.24;
      thigh.castShadow = true;
      hip.add(thigh);

      const knee = new THREE.Group();
      knee.position.set(0, -0.48, 0);
      const shin = new THREE.Mesh(new THREE.CylinderGeometry(0.072, 0.062, 0.44, 12), pantsMat);
      shin.position.y = -0.22;
      shin.castShadow = true;
      knee.add(shin);

      const boot = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.10, 0.24), bootMat);
      boot.position.set(0, -0.45, 0.04);
      boot.castShadow = true;
      knee.add(boot);

      hip.add(knee);
      return { hip, knee };
    };

    const leftLegRig = mkSegLeg(-0.15);
    const rightLegRig = mkSegLeg(0.15);
    hipsGroup.add(leftLegRig.hip, rightLegRig.hip);

    // Torso: Navy Uniform Core + High-Vis Reflective Vest + Silver Reflective Bands + Gold Epaulettes
    const torsoGroup = new THREE.Group();
    torsoGroup.position.set(0, 0.06, 0);
    hipsGroup.add(torsoGroup);

    const shirtCore = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.66, 0.24), navyUniformMat);
    shirtCore.position.set(0, 0.35, 0);
    shirtCore.castShadow = true;
    torsoGroup.add(shirtCore);

    const vestBody = new THREE.Mesh(new THREE.BoxGeometry(0.50, 0.56, 0.27), vestMat);
    vestBody.position.set(0, 0.32, 0);
    vestBody.castShadow = true;
    torsoGroup.add(vestBody);

    // Twin horizontal + twin vertical silver reflective vest strips (Reference Image 2)
    [0.18, 0.34].forEach((sy) => {
      const hStrip = new THREE.Mesh(new THREE.BoxGeometry(0.515, 0.055, 0.282), reflectMat);
      hStrip.position.set(0, sy, 0);
      torsoGroup.add(hStrip);
    });
    [-0.14, 0.14].forEach((sx) => {
      const vStrip = new THREE.Mesh(new THREE.BoxGeometry(0.055, 0.57, 0.282), reflectMat);
      vStrip.position.set(sx, 0.32, 0);
      torsoGroup.add(vStrip);
      if (!isTamper) {
        const epaulette = new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.025, 0.08), goldMat);
        epaulette.position.set(sx * 1.45, 0.67, 0);
        torsoGroup.add(epaulette);
      }
    });

    // Head + Dark Navy Bea Cukai Tactical Baseball Cap with Gold Crest Emblem (Reference Image 2)
    const headGroup = new THREE.Group();
    headGroup.position.set(0, 0.72, 0);
    const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.065, 0.075, 0.12, 10), skinMat);
    neck.position.y = 0.04;
    const head = new THREE.Mesh(new THREE.SphereGeometry(0.175, 16, 16), skinMat);
    head.position.y = 0.18;
    const capCrown = new THREE.Mesh(
      new THREE.SphereGeometry(0.192, 16, 12, 0, Math.PI * 2, 0, Math.PI * 0.54),
      capMat
    );
    capCrown.position.y = 0.225;
    const capBrim = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.024, 0.16), capMat);
    capBrim.position.set(0, 0.22, 0.19);
    capBrim.rotation.x = 0.12;
    const capCrest = new THREE.Mesh(new THREE.BoxGeometry(0.065, 0.065, 0.02), goldMat);
    capCrest.position.set(0, 0.275, 0.188);
    headGroup.add(neck, head, capCrown, capBrim);
    if (!isTamper) headGroup.add(capCrest);
    torsoGroup.add(headGroup);

    // Short-Sleeve Dark Navy Uniform Arms + Exposed Tanned Forearms (Reference Image 2)
    const mkSegArm = (shX) => {
      const shoulder = new THREE.Group();
      shoulder.position.set(shX, 0.60, 0);
      const upper = new THREE.Mesh(new THREE.CylinderGeometry(0.072, 0.064, 0.34, 10), navyUniformMat);
      upper.position.y = -0.17;
      upper.castShadow = true;
      shoulder.add(upper);

      const elbow = new THREE.Group();
      elbow.position.set(0, -0.34, 0);
      const forearm = new THREE.Mesh(new THREE.CylinderGeometry(0.056, 0.048, 0.32, 10), skinMat);
      forearm.position.y = -0.16;
      forearm.castShadow = true;
      elbow.add(forearm);

      const hand = new THREE.Mesh(new THREE.SphereGeometry(0.06, 10, 10), skinMat);
      hand.position.y = -0.34;
      elbow.add(hand);

      shoulder.add(elbow);
      return { shoulder, elbow, hand };
    };

    const leftArmRig = mkSegArm(-0.31);
    const rightArmRig = mkSegArm(0.31);
    torsoGroup.add(leftArmRig.shoulder, rightArmRig.shoulder);

    // Helper: Rugged Industrial CEISA Tablet in Left Hand (Matching Reference Image 2)
    const attachRuggedTablet = (armRig) => {
      const tabGroup = new THREE.Group();
      tabGroup.position.set(0.03, -0.34, 0.15);
      tabGroup.rotation.x = -Math.PI / 3.4;
      const bumper = new THREE.Mesh(
        new THREE.BoxGeometry(0.36, 0.45, 0.036),
        new THREE.MeshStandardMaterial({ color: 0x161a20, roughness: 0.72 })
      );
      const screen = new THREE.Mesh(
        new THREE.BoxGeometry(0.30, 0.39, 0.014),
        new THREE.MeshStandardMaterial({ map: this.getCustomsDocTexture(), roughness: 0.25, emissive: 0xffffff, emissiveIntensity: 0.14 })
      );
      screen.position.z = 0.018;
      tabGroup.add(bumper, screen);
      armRig.elbow.add(tabGroup);
    };

    // Helper: Ergonomic Pistol-Grip Handheld RFID Scanner Gun in Right Hand (Matching Reference Image 2)
    const buildPistolScannerGun = (isUnsealTool = false) => {
      const gun = new THREE.Group();
      gun.position.set(0, -0.34, 0.14);
      const darkMat = new THREE.MeshStandardMaterial({ color: 0x181c22, roughness: 0.48, metalness: 0.28 });
      const handle = new THREE.Mesh(new THREE.BoxGeometry(0.065, 0.18, 0.075), darkMat);
      handle.position.set(0, -0.05, -0.03);
      handle.rotation.x = -0.25;
      const barrel = new THREE.Mesh(new THREE.BoxGeometry(0.11, 0.09, 0.28), darkMat);
      barrel.position.set(0, 0.04, 0.06);
      const trigger = new THREE.Mesh(
        new THREE.BoxGeometry(0.04, 0.045, 0.04),
        new THREE.MeshStandardMaterial({ color: isUnsealTool ? 0x38bdf8 : 0xf97316, emissive: isUnsealTool ? 0x0284c7 : 0xea580c, emissiveIntensity: 0.65 })
      );
      trigger.position.set(0, -0.01, 0.03);
      const lens = new THREE.Mesh(
        new THREE.BoxGeometry(0.08, 0.05, 0.03),
        new THREE.MeshStandardMaterial({ color: isUnsealTool ? 0x22d3ee : 0x38bdf8, emissive: isUnsealTool ? 0x22d3ee : 0x38bdf8, emissiveIntensity: 1.4 })
      );
      lens.position.set(0, 0.04, 0.205);
      gun.add(handle, barrel, trigger, lens);
      return gun;
    };

    // Hand Tools per Role (TAMPER / SEAL / UNSEAL / INSPECT)
    let laserBeam = null;
    let handSeal = null;
    let unlockerTool = null;
    if (isTamper) {
      const cutter = new THREE.Group();
      cutter.position.set(0, -0.34, 0.14);
      const blade = new THREE.Mesh(new THREE.BoxGeometry(0.09, 0.07, 0.48), this.sharedMats.chrome);
      cutter.add(blade);
      const handleL = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.05, 0.30), new THREE.MeshStandardMaterial({ color: 0xdc2626 }));
      handleL.position.set(-0.05, 0, -0.14);
      const handleR = handleL.clone();
      handleR.position.x = 0.05;
      cutter.add(handleL, handleR);
      rightArmRig.elbow.add(cutter);
    } else if (isSeal) {
      handSeal = new THREE.Group();
      handSeal.position.set(0, -0.36, 0.16);
      const orangeMat = new THREE.MeshStandardMaterial({ color: 0xea580c, roughness: 0.42 });
      const faceMat = new THREE.MeshStandardMaterial({ map: this.getJT701FaceTexture(), roughness: 0.35 });
      const unitBody = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.36, 0.10), [orangeMat, orangeMat, orangeMat, orangeMat, faceMat, faceMat]);
      const shackle = new THREE.Mesh(
        new THREE.TorusGeometry(0.09, 0.022, 8, 14, Math.PI),
        new THREE.MeshStandardMaterial({ color: 0xcbd5e1, metalness: 0.85 })
      );
      shackle.position.y = 0.21;
      handSeal.add(unitBody, shackle);
      rightArmRig.elbow.add(handSeal);
      attachRuggedTablet(leftArmRig);
    } else if (isUnseal) {
      unlockerTool = buildPistolScannerGun(true);
      rightArmRig.elbow.add(unlockerTool);
      attachRuggedTablet(leftArmRig);
    } else {
      // INSPECT: Pistol-Grip Handheld RFID Scanner Gun + Subtle Cyan Scan Cone + Rugged CEISA Tablet (Reference Image 2)
      const scannerGun = buildPistolScannerGun(false);
      rightArmRig.elbow.add(scannerGun);

      const beamGeo = new THREE.CylinderGeometry(0.02, 0.14, 0.95, 12);
      beamGeo.rotateX(Math.PI / 2);
      const beamMat = new THREE.MeshBasicMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.0 });
      laserBeam = new THREE.Mesh(beamGeo, beamMat);
      laserBeam.position.set(0, -0.30, 0.72);
      rightArmRig.elbow.add(laserBeam);
      attachRuggedTablet(leftArmRig);
    }

    this.scene.add(group);
    this.stickmanGroup = group;
    this.stickmanParts = {
      hipsGroup,
      torsoGroup,
      headGroup,
      leftLeg: leftLegRig.hip,
      leftKnee: leftLegRig.knee,
      rightLeg: rightLegRig.hip,
      rightKnee: rightLegRig.knee,
      leftArm: leftArmRig.shoulder,
      leftElbow: leftArmRig.elbow,
      rightArm: rightArmRig.shoulder,
      rightElbow: rightArmRig.elbow,
      handSeal,
      unlockerTool,
      laserBeam,
      footRing
    };
    this.stickmanJointState = {
      lHipX: 0, rHipX: 0, lKneeX: 0, rKneeX: 0,
      lShX: 0, rShX: 0, lElbX: 0, rElbX: 0,
      hipsY: 0.98, torsoX: 0, torsoY: 0, headX: 0
    };
    return group;
  }

  /**
   * Computes exact world position of active container's rear E-Seal via localToWorld,
   * and sets up an unobstructed open-aisle approach for Third-Person Stickman POV + Macro Close-Up.
   */
  getActiveEsealWorldAnchor(preferredSource = "AUTO") {
    let hostMesh = null;
    let esealObj = null;
    let isYardStack = false;

    const src = String(preferredSource || "AUTO").toUpperCase();
    // Always sync activeDbYardMesh with current selected Inbound/Outbound container in window.app
    if (this.dbYardMeshes && this.dbYardMeshes.size > 0 && typeof window !== "undefined" && window.app) {
      const isOut = window.app.outboundState && window.app.outboundState.mode === "OUTBOUND";
      const actCn = isOut
        ? (window.app.outboundData && window.app.outboundData.container_no)
        : (window.app.activeInboundContainer && window.app.activeInboundContainer.container_no);
      if (actCn) {
        const up = String(actCn).toUpperCase();
        this.dbYardMeshes.forEach((m) => {
          if (m && m.userData && m.userData.containerNo === up) {
            this.activeDbYardMesh = m;
          }
        });
      }
    }
    if (src === "EXT_TRUCK" && this.extTruck && this.extTruck.visible) {
      hostMesh = this.extTruck;
      esealObj = this.extTruckEseal;
    } else if ((src === "YARD_A" || src === "YARD_B") && this.activeDbYardMesh && this.activeDbYardMesh.visible) {
      hostMesh = this.activeDbYardMesh;
      esealObj = this.activeDbYardMesh.userData && this.activeDbYardMesh.userData.esealBox;
      isYardStack = true;
    } else if (src === "YARD_A" && this.yardPlacedContainerA && this.yardPlacedContainerA.visible) {
      hostMesh = this.yardPlacedContainerA;
      esealObj = this.yardPlacedContainerA.userData && this.yardPlacedContainerA.userData.esealBox;
      isYardStack = true;
    } else if (src === "YARD_B" && this.yardPlacedContainerB && this.yardPlacedContainerB.visible) {
      hostMesh = this.yardPlacedContainerB;
      esealObj = this.yardPlacedContainerB.userData && this.yardPlacedContainerB.userData.esealBox;
      isYardStack = true;
    } else if (this.truck && this.containerMesh && this.containerMesh.visible) {
      hostMesh = this.truck;
      esealObj = this.esealMesh;
    } else if (this.extTruck && this.extTruckContainer && this.extTruckContainer.visible) {
      hostMesh = this.extTruck;
      esealObj = this.extTruckEseal;
    } else if (this.activeDbYardMesh && this.activeDbYardMesh.visible) {
      hostMesh = this.activeDbYardMesh;
      esealObj = this.activeDbYardMesh.userData && this.activeDbYardMesh.userData.esealBox;
      isYardStack = true;
    } else if (this.yardPlacedContainerB && this.yardPlacedContainerB.visible) {
      hostMesh = this.yardPlacedContainerB;
      esealObj = this.yardPlacedContainerB.userData && this.yardPlacedContainerB.userData.esealBox;
      isYardStack = true;
    } else if (this.yardPlacedContainerA && this.yardPlacedContainerA.visible) {
      hostMesh = this.yardPlacedContainerA;
      esealObj = this.yardPlacedContainerA.userData && this.yardPlacedContainerA.userData.esealBox;
      isYardStack = true;
    } else if (this.truck) {
      hostMesh = this.truck;
      esealObj = this.esealMesh;
    }

    if (!hostMesh) {
      return {
        esealPos: new THREE.Vector3(-32.5, 2.3, 34.8),
        lookTarget: new THREE.Vector3(-32.5, 1.7, 34.0),
        standPos: new THREE.Vector3(-32.5, 0.2, 33.3),
        startPos: new THREE.Vector3(-36.0, 0.2, 26.5),
        camPos: new THREE.Vector3(-35.2, 2.5, 31.2),
        faceYaw: 0
      };
    }

    hostMesh.updateMatrixWorld(true);
    const esealWorld = new THREE.Vector3();
    if (esealObj) {
      esealObj.getWorldPosition(esealWorld);
    } else {
      esealWorld.copy(hostMesh.localToWorld(new THREE.Vector3(0, 0, -5.72)));
    }

    // Use wide open Transfer Lane & cleared Z=-14 apron when inside Yard bays, else rear approach on open road
    const standPos = isYardStack
      ? hostMesh.localToWorld(new THREE.Vector3(-0.32, 0, -7.25))
      : hostMesh.localToWorld(new THREE.Vector3(-0.32, 0, -7.15));
    standPos.y = 0.2;

    const standAsidePos = isYardStack
      ? hostMesh.localToWorld(new THREE.Vector3(-1.05, 0, -7.15))
      : hostMesh.localToWorld(new THREE.Vector3(-1.05, 0, -7.05));
    standAsidePos.y = 0.2;

    const startPos = isYardStack
      ? hostMesh.localToWorld(new THREE.Vector3(-2.8, 0, -14.2))
      : hostMesh.localToWorld(new THREE.Vector3(-3.4, 0, -14.2));
    startPos.y = 0.2;

    // Macro close-up frames BOTH Stickman & rear container E-Seal doors completely unobstructed
    const camLocal = isYardStack
      ? new THREE.Vector3(-3.1, 2.55, -11.4)
      : new THREE.Vector3(-3.2, 2.45, -11.4);
    const camPos = hostMesh.localToWorld(camLocal);
    camPos.y = Math.max(2.55, esealWorld.y + 0.8);

    // Tight Macro Close-Up right on the Jointech JT701 E-Seal for interactive user click-to-lock
    const macroCamLocal = new THREE.Vector3(-0.18, 0.35, -8.15);
    const macroCamPos = hostMesh.localToWorld(macroCamLocal);
    macroCamPos.y = Math.max(2.25, esealWorld.y + 0.55);

    const lookTarget = esealWorld.clone().lerp(standPos.clone().setY(1.45), 0.32);

    const dx = esealWorld.x - standPos.x;
    const dz = esealWorld.z - standPos.z;
    const faceYaw = Math.atan2(dx, dz);

    // Half-perimeter unobstructed inspection strictly inside open Transfer Lane (local X in [-3.75, -2.45], >1.15m clear of container -1.28!)
    const centerPos = hostMesh.localToWorld(new THREE.Vector3(0, 0, 0));
    centerPos.y = 0.2;
    const pRearClose = hostMesh.localToWorld(new THREE.Vector3(-2.45, 0, -7.25)).setY(0.2);
    const pSideFront = hostMesh.localToWorld(new THREE.Vector3(-2.45, 0, 3.6)).setY(0.2);
    const pOuterFront = hostMesh.localToWorld(new THREE.Vector3(-3.75, 0, 3.6)).setY(0.2);
    const pOuterRear = hostMesh.localToWorld(new THREE.Vector3(-3.75, 0, -7.25)).setY(0.2);
    const walkAroundPts = [
      startPos.clone(),
      standPos.clone(),
      pRearClose,
      pSideFront,
      pOuterFront,
      pOuterRear,
      standPos.clone()
    ];
    const walkAroundCurve = this.buildSmoothFilletCurve(walkAroundPts, 0.65, true);
    if (walkAroundCurve) walkAroundCurve.updateArcLengths();

    return {
      esealPos: esealWorld,
      centerPos,
      lookTarget,
      standPos,
      standAsidePos,
      startPos,
      camPos,
      macroCamPos,
      faceYaw,
      walkAroundCurve
    };
  }

  spawnSealLockBurst(worldPos, colorHex = 0x10b981) {
    if (!this.scene || !worldPos) return;
    // Expanding emerald confirmation halo around E-Seal lock
    const ringMat = new THREE.MeshBasicMaterial({
      color: colorHex,
      side: THREE.DoubleSide,
      transparent: true,
      opacity: 0.95
    });
    const ring = new THREE.Mesh(new THREE.RingGeometry(0.18, 0.34, 24), ringMat);
    ring.position.copy(worldPos);
    this.scene.add(ring);
    this._trackTransientMesh(ring);
    this.animateProperty(ring.scale, "x", 3.6, 850);
    this.animateProperty(ring.scale, "y", 3.6, 850);
    this.animateProperty(ringMat, "opacity", 0.0, 850, () => {
      this._untrackTransientMesh(ring);
    });

    for (let i = 0; i < 16; i++) {
      const mat = new THREE.MeshBasicMaterial({
        color: i % 2 === 0 ? 0x34d399 : 0x38bdf8,
        transparent: true,
        opacity: 1.0
      });
      const mesh = new THREE.Mesh(new THREE.SphereGeometry(0.055, 6, 6), mat);
      mesh.position.copy(worldPos);
      this.scene.add(mesh);
      this.sparkParticles.push({
        mesh,
        vel: new THREE.Vector3(
          (Math.random() - 0.5) * 2.8,
          Math.random() * 2.4 + 0.5,
          (Math.random() - 0.5) * 2.8
        ),
        life: 0.65 + Math.random() * 0.4,
        maxLife: 1.05
      });
    }
  }

  spawnCutSparks(worldPos, count = 24) {
    if (!this.scene || !worldPos) return;
    for (let i = 0; i < count; i++) {
      const mat = new THREE.MeshBasicMaterial({
        color: i % 2 === 0 ? 0xfacc15 : 0xf97316,
        transparent: true,
        opacity: 1.0
      });
      const mesh = new THREE.Mesh(new THREE.SphereGeometry(0.065, 6, 6), mat);
      mesh.position.copy(worldPos);
      this.scene.add(mesh);
      this.sparkParticles.push({
        mesh,
        vel: new THREE.Vector3(
          (Math.random() - 0.5) * 4.8,
          Math.random() * 3.2 + 0.8,
          (Math.random() - 0.5) * 4.8
        ),
        life: 0.65 + Math.random() * 0.55,
        maxLife: 1.2
      });
    }
  }

  _startStickmanSequence(mode, targetState, source, onComplete, opts = {}) {
    // Pause truck briefly if mid-route so container stays parked in front of Stickman
    const wasTruckMoving = Boolean(this.isMoving);
    if (wasTruckMoving) {
      this.isMoving = false;
    }

    // Ensure container box + E-Seal/padlock are visible when no Yard stack is active
    const anyYardActive =
      (this.yardPlacedContainerA && this.yardPlacedContainerA.visible) ||
      (this.yardPlacedContainerB && this.yardPlacedContainerB.visible);
    if (!anyYardActive && this.containerMesh && !this.containerMesh.visible && (!this.extTruck || !this.extTruck.visible)) {
      this.setContainerLoaded(true, mode === "TAMPER" ? "TAMPER" : mode === "SEAL" ? "MECHANICAL" : "LOCKED");
    }

    const anchor = this.getActiveEsealWorldAnchor(source);
    this.createStickmanInspector(mode);
    if (wasTruckMoving) {
      this._resumeTruckMoveAfterStickman = true;
    }
    this.stickmanGroup.position.copy(anchor.startPos);

    // Compute Third-Person Over-The-Shoulder camera right behind Stickman
    const walkDir = new THREE.Vector3().subVectors(anchor.standPos, anchor.startPos).normalize();
    const walkYaw = Math.atan2(walkDir.x, walkDir.z);
    this.stickmanGroup.rotation.y = walkYaw;

    const rightVec = new THREE.Vector3(walkDir.z, 0, -walkDir.x);
    const povStartPos = anchor.startPos.clone()
      .addScaledVector(walkDir, -4.6)
      .addScaledVector(rightVec, 1.05);
    povStartPos.y = 2.85;
    const povStartTarget = anchor.startPos.clone().addScaledVector(walkDir, 3.2);
    povStartTarget.y = 1.35;

    this.cameraFollowTarget = null;
    this.transitionCamera(povStartPos, povStartTarget, 750);

    const interactiveClick = Boolean(opts && opts.interactiveClick && (mode === "SEAL" || mode === "UNSEAL"));
    const walkAround = Boolean(opts && opts.walkAroundContainer && mode === "INSPECT");
    this.stickmanAnim = {
      mode,
      targetState,
      interactiveClick,
      walkAround,
      elapsed: 0,
      walkDuration: walkAround ? 6.2 : 2.8,
      actDuration: interactiveClick ? (mode === "UNSEAL" ? 1.5 : 1.8) : (walkAround ? 2.4 : 3.0),
      holdDuration: interactiveClick ? 1.7 : 1.6,
      anchor,
      walkDir,
      rightVec,
      walkYaw,
      macroStarted: false,
      tightZoomStarted: false,
      mountedPending: false,
      waitingClick: false,
      lockConfirmed: !interactiveClick,
      lockElapsed: 0,
      acted: false,
      secondSpark: false,
      onComplete
    };
  }

  _configureInteractiveEsealPrompt(mode) {
    const titleEl = document.getElementById("eseal-prompt-title");
    const subEl = document.getElementById("eseal-prompt-sub");
    const iconEl = document.getElementById("btn-eseal-interactive-icon");
    const txtEl = document.getElementById("btn-eseal-interactive-text");
    const btnEl = document.getElementById("btn-eseal-interactive-lock");
    if (mode === "UNSEAL") {
      if (titleEl) titleEl.innerText = "Jointech JT701 Terkunci — Otoritas Pembukaan Bea Cukai";
      if (subEl) subEl.innerHTML = 'Klik langsung unit <strong class="text-sky-300">E-Seal JT701</strong> di pintu kontainer 3D atau tekan tombol kanan untuk membuka segel.';
      if (iconEl) iconEl.className = "fa-solid fa-unlock-keyhole text-[10px]";
      if (txtEl) txtEl.innerText = "Buka E-Seal JT701 (BC)";
      if (btnEl) btnEl.className = "px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white text-[11px] font-semibold whitespace-nowrap transition flex items-center gap-1.5 shrink-0 cursor-pointer";
    } else {
      if (titleEl) titleEl.innerText = "Jointech JT701 E-Seal Terpasang (Belum Terkunci)";
      if (subEl) subEl.innerHTML = 'Klik langsung unit <strong class="text-sky-300">E-Seal JT701</strong> di pintu kontainer 3D atau tekan tombol kanan untuk mengunci.';
      if (iconEl) iconEl.className = "fa-solid fa-lock text-[10px]";
      if (txtEl) txtEl.innerText = "Kunci E-Seal JT701";
      if (btnEl) btnEl.className = "px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-[11px] font-semibold whitespace-nowrap transition flex items-center gap-1.5 shrink-0 cursor-pointer";
    }
  }

  confirmInteractiveEsealLock() {
    const sa = this.stickmanAnim;
    const promptEl = document.getElementById("eseal-click-prompt");
    if (promptEl) promptEl.classList.add("hidden");
    this.awaitingEsealUserClick = false;

    if (!sa || !sa.waitingClick) return;
    sa.waitingClick = false;
    sa.lockConfirmed = true;
    sa.lockElapsed = 0;

    // Trigger immediate tactile sound + JT701 lock/unlock snap
    const nextSt = sa.mode === "UNSEAL" ? "UNLOCKED" : (sa.targetState || "LOCKED");
    this.setEsealLockState(nextSt);
    this.spawnSealLockBurst(sa.anchor.esealPos, sa.mode === "UNSEAL" ? 0x38bdf8 : 0x10b981);
    this.playSoundEffect("ting");
    this.playSoundEffect("rfid_beep");
  }

  playEsealInspectionAnimation(source = "AUTO", onComplete = null, opts = {}) {
    this._startStickmanSequence("INSPECT", null, source, onComplete, opts);
  }

  playEsealSealActionAnimation(source = "AUTO", targetState = "LOCKED", onComplete = null, opts = {}) {
    const mode = String(targetState || "").toUpperCase().includes("UNLOCK") || (opts && opts.actionType === "UNSEAL")
      ? "UNSEAL"
      : "SEAL";
    this._startStickmanSequence(mode, targetState, source, onComplete, opts);
  }

  playEsealTamperCutAnimation(source = "AUTO", onComplete = null) {
    this._startStickmanSequence("TAMPER", "TAMPER", source, onComplete);
  }

  /* ==============================================================
     RESIZE HANDLER & HIGH-FPS DELTA-TIME RENDER LOOP
     ============================================================== */
  onResize() {
    if (!this.container || !this.renderer || !this.camera) return;
    const w = this.container.clientWidth || window.innerWidth;
    const h = this.container.clientHeight || window.innerHeight;
    if (w > 20 && h > 20) {
      this.camera.aspect = w / h;
      this.camera.updateProjectionMatrix();
      this.renderer.setSize(w, h, false);
      if (this.canvas) {
        this.canvas.style.width = "100%";
        this.canvas.style.height = "100%";
      }
    }
  }

  resumeLoop() {
    if (!this.initialized) {
      this.init();
      return;
    }
    this.onResize();
    if (!this.animationId) {
      if (this.clock) this.clock.getDelta();
      this.animate();
    }
  }

  animate() {
    if (!this.canvas || this.canvas.offsetParent === null) {
      this.animationId = null;
      return;
    }
    this.animationId = requestAnimationFrame(() => this.animate());

    const rawDt = Math.min(this.clock.getDelta(), 0.10);
    const spd = this.simSpeed || 1.0;
    const dt = this.isPaused ? 0 : rawDt * spd;
    const now = performance.now();

    // 1. Update Active Property Animations (Pause, Speed-Multiplier & Re-Entrant Safe)
    if (!this.isPaused && this.activeAnimations.length > 0) {
      const doneCallbacks = [];
      for (let i = this.activeAnimations.length - 1; i >= 0; i--) {
        const anim = this.activeAnimations[i];
        if (!anim) continue;
        anim.elapsed = (anim.elapsed || 0) + rawDt * 1000 * spd;
        const t = Math.min(1, anim.elapsed / anim.duration);
        anim.update(t);
        if (t >= 1) {
          this.activeAnimations.splice(i, 1);
          if (anim.onDone) doneCallbacks.push(anim.onDone);
        }
      }
      for (let j = 0; j < doneCallbacks.length; j++) {
        doneCallbacks[j]();
      }
    }

    // 1b. Evaluate Stop-Line Barrier Waiters (>= 80% open threshold, Re-Entrant Safe)
    if (!this.isPaused && this.barrierWaiters.length > 0) {
      const maxOpenZ = Math.PI / 2.15;
      const waiterCallbacks = [];
      for (let i = this.barrierWaiters.length - 1; i >= 0; i--) {
        const w = this.barrierWaiters[i];
        if (!w) continue;
        const arm = w.gateType === "OUT" ? this.outboundBarrierArm : this.barrierArm;
        const ratio = arm ? Math.abs(arm.rotation.z) / maxOpenZ : 1.0;
        if (ratio >= w.minRatio) {
          this.barrierWaiters.splice(i, 1);
          if (w.callback) waiterCallbacks.push(w.callback);
        }
      }
      for (let j = 0; j < waiterCallbacks.length; j++) {
        waiterCallbacks[j]();
      }
    }

    // 1c. Smooth 0.8 - 1.0s Cinematic Camera Transition
    if (this.cameraTransition && this.camera && this.controls) {
      const tr = this.cameraTransition;
      tr.elapsed += rawDt * 1000;
      const t = Math.min(1, tr.elapsed / tr.duration);
      const ease = t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
      this.camera.position.lerpVectors(tr.startPos, tr.endPos, ease);
      this.clampCameraPosition(this.camera.position);
      this.controls.target.lerpVectors(tr.startTarget, tr.endTarget, ease);
      if (t >= 1) {
        this.cameraTransition = null;
      }
    }

    // 2. Update Internal Terminal Truck (with natural ease-in/ease-out acceleration & braking)
    if (!this.isPaused && this.isMoving && this.routeCurve && this.truck) {
      const easeSpeed = 0.42 + 0.78 * Math.sin(Math.PI * this.routeProgress);
      const step = this.routeSpeed * easeSpeed * (dt * 60);
      this.routeProgress = Math.min(1, this.routeProgress + step);

      const pt = this.routeCurve.getPointAt(this.routeProgress);
      this.truck.position.copy(pt);

      const tan = this.routeCurve.getTangentAt(this.routeProgress);
      if (tan.lengthSq() > 0.0001) {
        const targetYaw = Math.atan2(tan.x, tan.z);
        this.truck.rotation.y = this.lerpAngle(this.truck.rotation.y, targetYaw, Math.min(1, dt * 12));
      }

      const wheelSpin = step * 95;
      this.truckWheels.forEach((w) => {
        w.rotation.x += wheelSpin;
      });

      if (this.routeProgress >= 1) {
        const endTan = this.routeCurve.getTangentAt(1);
        if (endTan && endTan.lengthSq() > 0.0001) {
          this.truck.rotation.y = Math.atan2(endTan.x, endTan.z);
        }
        this.isMoving = false;
        const cb = this.onRouteComplete;
        this.onRouteComplete = null;
        if (cb) cb();
      }
    }

    // 3. Update External Highway Truck
    if (!this.isPaused && this.isExtMoving && this.extRouteCurve && this.extTruck) {
      const easeSpeed = 0.42 + 0.78 * Math.sin(Math.PI * this.extRouteProgress);
      const step = this.extRouteSpeed * easeSpeed * (dt * 60);
      this.extRouteProgress = Math.min(1, this.extRouteProgress + step);

      const pt = this.extRouteCurve.getPointAt(this.extRouteProgress);
      this.extTruck.position.copy(pt);

      const tan = this.extRouteCurve.getTangentAt(this.extRouteProgress);
      if (tan.lengthSq() > 0.0001) {
        const targetYaw = Math.atan2(tan.x, tan.z);
        this.extTruck.rotation.y = this.lerpAngle(this.extTruck.rotation.y, targetYaw, Math.min(1, dt * 12));
      }

      const wheelSpin = step * 95;
      this.extTruckWheels.forEach((w) => {
        w.rotation.x += wheelSpin;
      });

      if (this.extRouteProgress >= 1) {
        const endTan = this.extRouteCurve.getTangentAt(1);
        if (endTan && endTan.lengthSq() > 0.0001) {
          this.extTruck.rotation.y = Math.atan2(endTan.x, endTan.z);
        }
        this.isExtMoving = false;
        const cb = this.onExtRouteComplete;
        this.onExtRouteComplete = null;
        if (cb) cb();
      }
    }

    // 3b. Dynamic Auto-Follow Chase-Cam when strictly tracking TRUCK / EXT_TRUCK (never hijacks RTG/STS/Gate cameras)
    if (
      this.autoFollowEnabled &&
      !this.manualCameraPaused &&
      !this.cameraTransition &&
      (this.cameraFollowTarget === "TRUCK" || this.cameraFollowTarget === "EXT_TRUCK")
    ) {
      const targetKey = this.cameraFollowTarget === "EXT_TRUCK" ? "EXT_TRUCK" : "TRUCK";
      const desired = this.computeFollowCameraDesired(targetKey);
      if (desired && this.camera && this.controls) {
        const followLerp = Math.min(1, rawDt * 4.2);
        this.camera.position.lerp(desired.pos, followLerp);
        this.clampCameraPosition(this.camera.position);
        this.controls.target.lerp(desired.target, Math.min(1, rawDt * 6.5));
      }
    }

    // 3c. Fluid Biomechanical Stickman Walk (pelvis + knees + elbows + lerp) -> Mount JT701 -> Interactive Macro Click-to-Lock
    if (!this.isPaused && this.stickmanAnim && this.stickmanGroup && this.stickmanParts) {
      const sa = this.stickmanAnim;
      const parts = this.stickmanParts;
      const anchor = sa.anchor;
      const holdDur = sa.holdDuration || 1.6;
      const js = this.stickmanJointState || (this.stickmanJointState = {
        lHipX: 0, rHipX: 0, lKneeX: 0, rKneeX: 0,
        lShX: 0, rShX: 0, lElbX: 0, rElbX: 0,
        hipsY: 0.98, torsoX: 0, torsoY: 0, headX: 0
      });

      const tgt = {
        lHipX: 0, rHipX: 0, lKneeX: 0.04, rKneeX: 0.04,
        lShX: 0.06, rShX: 0.06, lElbX: -0.22, rElbX: -0.22,
        hipsY: 0.98, torsoX: 0, torsoY: 0, headX: 0
      };

      if (!sa.waitingClick) {
        sa.elapsed += dt;
      }

      if (sa.elapsed <= sa.walkDuration) {
        // PHASE 1: Natural Walk Cycle (either linear approach or 360 walk-around container perimeter)
        const u = Math.min(1, sa.elapsed / sa.walkDuration);
        const smoothU = u < 0.5 ? 2 * u * u : 1 - Math.pow(-2 * u + 2, 2) / 2;

        if (sa.walkAround && anchor.walkAroundCurve) {
          const curvePt = anchor.walkAroundCurve.getPointAt(smoothU);
          const curveTan = anchor.walkAroundCurve.getTangentAt(smoothU);
          this.stickmanGroup.position.copy(curvePt);
          const moveYaw = curveTan.lengthSq() > 0.0001 ? Math.atan2(curveTan.x, curveTan.z) : sa.walkYaw;
          this.stickmanGroup.rotation.y = u > 0.88
            ? this.lerpAngle(moveYaw, anchor.faceYaw, (u - 0.88) / 0.12)
            : this.lerpAngle(this.stickmanGroup.rotation.y, moveYaw, Math.min(1, rawDt * 10));

          if (!this.cameraTransition && this.autoFollowEnabled && !this.manualCameraPaused && this.camera && this.controls && anchor.centerPos) {
            const outward = curvePt.clone().sub(anchor.centerPos).setY(0);
            if (outward.lengthSq() < 0.01) outward.set(0, 0, -1);
            outward.normalize();
            const desiredCam = curvePt.clone().addScaledVector(outward, 4.4);
            desiredCam.y = 3.25;
            const desiredTgt = anchor.centerPos.clone().lerp(curvePt, 0.35);
            desiredTgt.y = 1.65;
            this.camera.position.lerp(this.clampCameraPosition(desiredCam), Math.min(1, rawDt * 4.5));
            this.controls.target.lerp(desiredTgt, Math.min(1, rawDt * 6.0));
          }
        } else {
          this.stickmanGroup.position.lerpVectors(anchor.startPos, anchor.standPos, smoothU);
          this.stickmanGroup.rotation.y = this.lerpAngle(sa.walkYaw, anchor.faceYaw, Math.max(0, (u - 0.65) / 0.35));

          if (!this.cameraTransition && this.autoFollowEnabled && !this.manualCameraPaused && this.camera && this.controls) {
            const sp = this.stickmanGroup.position;
            const desiredCam = sp.clone().addScaledVector(sa.walkDir, -4.6).addScaledVector(sa.rightVec, 1.05);
            desiredCam.y = 2.85;
            const desiredTgt = sp.clone().lerp(anchor.esealPos, 0.45);
            desiredTgt.y = 1.35;
            this.camera.position.lerp(this.clampCameraPosition(desiredCam), Math.min(1, rawDt * 5.0));
            this.controls.target.lerp(desiredTgt, Math.min(1, rawDt * 6.0));
          }
        }

        const cycle = sa.elapsed * 7.2;
        const lWave = Math.sin(cycle);
        const rWave = Math.sin(cycle + Math.PI);
        const fade = u > 0.88 ? Math.max(0.1, (1 - u) / 0.12) : 1.0;

        tgt.lHipX = lWave * 0.55 * fade;
        tgt.rHipX = rWave * 0.55 * fade;
        tgt.lKneeX = (Math.max(0, -lWave) * 0.68 + 0.08) * fade;
        tgt.rKneeX = (Math.max(0, -rWave) * 0.68 + 0.08) * fade;
        tgt.lShX = (sa.mode === "INSPECT" || sa.mode === "UNSEAL") ? (sa.walkAround ? -0.78 : -0.48 + rWave * 0.12 * fade) : rWave * 0.42 * fade;
        tgt.rShX = (sa.mode === "SEAL" || sa.mode === "UNSEAL") ? -0.45 + lWave * 0.15 * fade : lWave * 0.42 * fade;
        tgt.lElbX = (sa.mode === "INSPECT" || sa.mode === "UNSEAL") ? (sa.walkAround ? -0.88 : -0.78) : -0.35 - Math.max(0, lWave) * 0.22;
        tgt.rElbX = (sa.mode === "SEAL" || sa.mode === "UNSEAL") ? -0.65 : -0.35 - Math.max(0, rWave) * 0.22;
        tgt.hipsY = 0.98 + Math.abs(Math.sin(cycle * 2)) * 0.045 * fade;
        tgt.torsoY = (sa.walkAround && u > 0.2 && u < 0.85) ? -0.25 : lWave * 0.08 * fade;
        tgt.headX = sa.walkAround ? -0.08 + Math.sin(sa.elapsed * 2.5) * 0.08 : 0;
        if (sa.walkAround && parts.laserBeam) {
          parts.laserBeam.material.opacity = 0.45 + Math.sin(sa.elapsed * 8) * 0.18;
        }
      } else if (sa.elapsed <= sa.walkDuration + sa.actDuration) {
        // PHASE 2: Reach Rear Container Door — Inspect / Mount JT701 / Prepare Unseal Tool / Tamper
        if (!sa.macroStarted) {
          sa.macroStarted = true;
          if (this.autoFollowEnabled && !this.manualCameraPaused) {
            this.transitionCamera(anchor.camPos, anchor.lookTarget || anchor.esealPos, 780);
          }
        }
        const aTime = (sa.elapsed - sa.walkDuration) / sa.actDuration;
        this.stickmanGroup.position.copy(anchor.standPos);
        this.stickmanGroup.rotation.y = anchor.faceYaw;

        if (sa.mode === "SEAL") {
          const reach = Math.sin(Math.min(1, aTime * 1.25) * Math.PI * 0.5);
          tgt.torsoX = 0.14 * reach;
          tgt.lKneeX = 0.16;
          tgt.rKneeX = 0.16;
          tgt.lShX = -0.95 * reach;
          tgt.rShX = -1.25 * reach;
          tgt.lElbX = -0.55 * reach;
          tgt.rElbX = -0.45 * reach;

          if (!sa.mountedPending && aTime >= 0.52) {
            sa.mountedPending = true;
            if (parts.handSeal) parts.handSeal.visible = false;
            this.setEsealLockState(sa.interactiveClick ? "PENDING_LOCK" : (sa.targetState || "LOCKED"));
            if (!sa.interactiveClick) {
              this.spawnSealLockBurst(anchor.esealPos, 0x10b981);
              this.playSoundEffect("ting");
            }
            this.playSoundEffect("rfid_beep");
          }
        } else if (sa.mode === "UNSEAL") {
          const reach = Math.sin(Math.min(1, aTime * 1.25) * Math.PI * 0.5);
          tgt.torsoX = 0.12 * reach;
          tgt.lShX = -0.85;
          tgt.lElbX = -0.88;
          tgt.rShX = -1.18 * reach;
          tgt.rElbX = -0.52 * reach;
          tgt.headX = -0.06;

          if (!sa.mountedPending && aTime >= 0.52) {
            sa.mountedPending = true;
            this.setEsealLockState(sa.interactiveClick ? "PENDING_UNLOCK" : "UNLOCKED");
            if (!sa.interactiveClick) {
              this.spawnSealLockBurst(anchor.esealPos, 0x38bdf8);
              this.playSoundEffect("ting");
            }
            this.playSoundEffect("rfid_beep");
          }
        } else {
          tgt.torsoX = 0.08;
          if (sa.mode === "INSPECT") {
            // Left hand raises Customs Manifest Document to read/compare while right hand scans cargo
            tgt.lShX = -0.82;
            tgt.lElbX = -0.88;
            tgt.headX = Math.sin(aTime * Math.PI * 3) * 0.12 - 0.06;
          } else {
            tgt.lShX = -0.25;
          }
          tgt.rShX = -1.15 + Math.sin(aTime * Math.PI * 4) * 0.12;
          tgt.rElbX = -0.52;
          if (parts.laserBeam) {
            parts.laserBeam.material.opacity = 0.72 + Math.sin(aTime * Math.PI * 10) * 0.22;
          }
          if (!sa.acted && aTime >= 0.42) {
            sa.acted = true;
            if (sa.mode === "TAMPER") {
              this.spawnCutSparks(anchor.esealPos, 28);
              this.setEsealLockState("TAMPER");
              this.triggerGate01TamperAlarm(true);
            } else {
              this.playSoundEffect("rfid_beep");
            }
          }
          if (sa.mode === "TAMPER" && !sa.secondSpark && aTime >= 0.72) {
            sa.secondSpark = true;
            this.spawnCutSparks(anchor.esealPos, 22);
          }
        }
      } else if (sa.interactiveClick && !sa.lockConfirmed) {
        // PHASE 2.5: Interactive Macro Close-Up right on JT701 waiting for User Click (Lock or Unlock)!
        if (!sa.tightZoomStarted) {
          sa.tightZoomStarted = true;
          sa.waitingClick = true;
          this.awaitingEsealUserClick = true;
          this._configureInteractiveEsealPrompt(sa.mode);
          this.setEsealLockState(sa.mode === "UNSEAL" ? "PENDING_UNLOCK" : "PENDING_LOCK");
          if (this.autoFollowEnabled && !this.manualCameraPaused && anchor.macroCamPos) {
            this.transitionCamera(anchor.macroCamPos, anchor.esealPos, 780);
          }
          const promptEl = document.getElementById("eseal-click-prompt");
          if (promptEl) promptEl.classList.remove("hidden");
        }
        // Step gracefully slightly aside so JT701 fills center of Macro Close-Up
        if (anchor.standAsidePos) {
          this.stickmanGroup.position.lerp(anchor.standAsidePos, Math.min(1, rawDt * 5.0));
        }
        tgt.lShX = -0.35;
        tgt.rShX = sa.mode === "UNSEAL" ? -0.95 : -0.25;
        tgt.lElbX = -0.45;
        tgt.rElbX = sa.mode === "UNSEAL" ? -0.45 : -0.22;
        tgt.headX = -0.05;
      } else if (sa.interactiveClick && sa.lockConfirmed && sa.lockElapsed < holdDur) {
        // PHASE 3A: User clicked JT701 -> Unlocker Tool / RFID Swipe + Confirmation Nod
        sa.lockElapsed += rawDt;
        const lp = Math.min(1, sa.lockElapsed / holdDur);
        if (lp < 0.42) {
          if (sa.mode === "UNSEAL") {
            tgt.rShX = -1.25;
            tgt.rElbX = -0.42;
            tgt.lShX = -0.75;
            tgt.lElbX = -0.75;
          } else {
            tgt.lShX = -1.1;
            tgt.lElbX = -0.4;
          }
          tgt.torsoX = 0.08;
        } else {
          tgt.headX = Math.sin(Math.min(1, (lp - 0.42) * 3) * Math.PI) * 0.22;
        }
      } else if (!sa.interactiveClick && sa.elapsed <= sa.walkDuration + sa.actDuration + holdDur) {
        // PHASE 3B: Deliberate Hold after Inspect / Tamper
        this.stickmanGroup.position.copy(anchor.standPos);
        if (parts.laserBeam) parts.laserBeam.material.opacity = 0.0;
      } else {
        const doneCb = sa.onComplete;
        this.despawnStickmanAndEffects();
        if (doneCb) doneCb();
      }

      // Smooth Exponential Lerp on all skeletal joints every frame
      if (this.stickmanParts && this.stickmanJointState) {
        const k = Math.min(1, rawDt * 12);
        js.lHipX = THREE.MathUtils.lerp(js.lHipX, tgt.lHipX, k);
        js.rHipX = THREE.MathUtils.lerp(js.rHipX, tgt.rHipX, k);
        js.lKneeX = THREE.MathUtils.lerp(js.lKneeX, tgt.lKneeX, k);
        js.rKneeX = THREE.MathUtils.lerp(js.rKneeX, tgt.rKneeX, k);
        js.lShX = THREE.MathUtils.lerp(js.lShX, tgt.lShX, k);
        js.rShX = THREE.MathUtils.lerp(js.rShX, tgt.rShX, k);
        js.lElbX = THREE.MathUtils.lerp(js.lElbX, tgt.lElbX, k);
        js.rElbX = THREE.MathUtils.lerp(js.rElbX, tgt.rElbX, k);
        js.hipsY = THREE.MathUtils.lerp(js.hipsY, tgt.hipsY, k);
        js.torsoX = THREE.MathUtils.lerp(js.torsoX, tgt.torsoX, k);
        js.torsoY = THREE.MathUtils.lerp(js.torsoY, tgt.torsoY, k);
        js.headX = THREE.MathUtils.lerp(js.headX, tgt.headX, k);

        parts.hipsGroup.position.y = js.hipsY;
        parts.torsoGroup.rotation.x = js.torsoX;
        parts.torsoGroup.rotation.y = js.torsoY;
        parts.headGroup.rotation.x = js.headX;
        parts.leftLeg.rotation.x = js.lHipX;
        parts.leftKnee.rotation.x = js.lKneeX;
        parts.rightLeg.rotation.x = js.rHipX;
        parts.rightKnee.rotation.x = js.rKneeX;
        parts.leftArm.rotation.x = js.lShX;
        parts.leftElbow.rotation.x = js.lElbX;
        parts.rightArm.rotation.x = js.rShX;
        parts.rightElbow.rotation.x = js.rElbX;

        if (parts.footRing) {
          const ps = 1.0 + Math.sin(now * 0.006) * 0.12;
          parts.footRing.scale.set(ps, ps, 1);
        }
      }
    }

    // 3d. Update Spark Particles Physics & Cleanup
    if (this.sparkParticles.length > 0) {
      for (let i = this.sparkParticles.length - 1; i >= 0; i--) {
        const sp = this.sparkParticles[i];
        sp.life -= rawDt;
        if (sp.life <= 0) {
          this.scene.remove(sp.mesh);
          this.sparkParticles.splice(i, 1);
        } else {
          sp.mesh.position.addScaledVector(sp.vel, rawDt);
          sp.vel.y -= 9.5 * rawDt;
          sp.mesh.material.opacity = Math.max(0, sp.life / sp.maxLife);
        }
      }
    }

    // 4. Update Ambient Highway Trucks (with Collision-Avoidance Braking against Active Trucks)
    this.highwayTrucks.forEach((ht) => {
      let yieldBrake = false;
      [this.truck, this.extTruck].forEach((act) => {
        if (!act || !act.visible) return;
        const ap = act.position;
        const hp = ht.group.position;
        if (ap.z > 42 && Math.abs(hp.z - ap.z) < 12.5) {
          const dxAhead = (ap.x - hp.x) * ht.dir;
          if (dxAhead > -22 && dxAhead < 44) {
            yieldBrake = true;
          }
        }
      });

      if (!yieldBrake) {
        ht.group.position.x += ht.dir * ht.speed * dt;
        if (ht.dir > 0 && ht.group.position.x > 96) ht.group.position.x = -96;
        if (ht.dir < 0 && ht.group.position.x < -96) ht.group.position.x = 96;

        const spin = ht.speed * dt * 1.4;
        ht.wheels.forEach((w) => {
          w.rotation.x += spin;
        });
      }
    });

    // 5. Gentle Ocean Bobbing
    const tSec = now * 0.001;
    if (this.shipGroup) {
      this.shipGroup.position.y = -0.5 + Math.sin(tSec * 1.3) * 0.1;
      this.shipGroup.rotation.z = Math.sin(tSec * 0.9) * 0.005;
    }

    // 6. Tamper Alarm Strobe & Interactive JT701 E-Seal Target Reticle Pulse
    if (this.tamperAlarmActive && this.tamperAlarmLight) {
      this.tamperAlarmLight.intensity = Math.sin(tSec * 14) > 0 ? 3.5 : 0.2;
    }
    if (this.scanRing && this.scanRing.material.opacity > 0.05) {
      const s = 1.0 + Math.sin(tSec * 6) * 0.08;
      this.scanRing.scale.set(s, s, 1);
    }
    if (this.awaitingEsealUserClick) {
      const pulse = 1.0 + Math.sin(tSec * 6.5) * 0.14;
      [
        this.esealMesh,
        this.activeDbYardMesh && this.activeDbYardMesh.userData && this.activeDbYardMesh.userData.esealBox,
        this.yardPlacedContainerA && this.yardPlacedContainerA.userData.esealBox,
        this.yardPlacedContainerB && this.yardPlacedContainerB.userData.esealBox
      ].forEach((hw) => {
        if (hw && hw.userData && hw.userData.esealParts && hw.userData.esealParts.hitRing) {
          const hr = hw.userData.esealParts.hitRing;
          hr.visible = true;
          hr.scale.set(pulse, pulse, 1);
          if (hr.material) hr.material.opacity = 0.65 + Math.sin(tSec * 6.5) * 0.28;
        }
      });
    }

    if (this.controls) this.controls.update();
    this.renderer.render(this.scene, this.camera);
  }
}

const sim3D = new Sim3D("canvas3d-container");
window.Sim3D = Sim3D;
window.sim3D = sim3D;
