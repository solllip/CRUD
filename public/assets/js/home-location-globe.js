(() => {
    const D3_URLS = [
        "https://d3js.org/d3.v7.min.js",
        "https://cdn.jsdelivr.net/npm/d3@7/dist/d3.min.js"
    ];
    const TOPOJSON_URLS = [
        "https://unpkg.com/topojson-client@3",
        "https://cdn.jsdelivr.net/npm/topojson-client@3/dist/topojson-client.min.js"
    ];
    const WORLD_URLS = [
        "/assets/data/countries-50m.json",
        "https://cdn.jsdelivr.net/npm/world-atlas@2/countries-50m.json"
    ];

    const yucatanCenter = [-89.6225, 20.9674];
    const routes = [
        {
            name: "Houston, TX",
            chip: "Texas",
            coords: [-95.3698, 29.7604],
            copy: "Conexion directa con uno de los principales hubs industriales de Norteamerica."
        },
        {
            name: "Miami, FL",
            chip: "Florida",
            coords: [-80.1918, 25.7617],
            copy: "Puerta logistica hacia Florida, el Caribe y mercados de alto consumo."
        },
        {
            name: "Dallas, TX",
            chip: "Dallas",
            coords: [-96.797, 32.7767],
            copy: "Acceso competitivo hacia centros de manufactura, distribucion y servicios."
        },
        {
            name: "La Habana",
            chip: "Caribe",
            coords: [-82.3666, 23.1136],
            copy: "Cercania natural con el Caribe para comercio, turismo e intercambio regional."
        },
        {
            name: "Toronto",
            chip: "Canada",
            coords: [-79.3832, 43.6532],
            copy: "Conexion con cadenas de valor de Canada y Norteamerica."
        },
        {
            name: "Guatemala",
            chip: "Guatemala",
            coords: [-90.5133, 14.6349],
            copy: "Ventaja regional para atender Centroamerica desde el sureste mexicano."
        },
        {
            name: "Orlando, FL",
            chip: "Orlando",
            coords: [-81.3792, 28.5383],
            copy: "Ruta relevante para negocios, servicios y movilidad internacional."
        },
        {
            name: "Panama",
            chip: "Panama",
            coords: [-79.5199, 8.9824],
            copy: "Escala estrategica para comercio maritimo y conectividad continental."
        },
        {
            name: "Sudamerica",
            chip: "Sudamerica",
            coords: [-55, -15],
            copy: "Proyeccion hacia mercados latinoamericanos desde una ubicacion estable."
        },
        {
            name: "Europa",
            chip: "Europa",
            coords: [4.4, 48.8],
            copy: "Puente para capital, tecnologia y nuevas cadenas industriales."
        },
        {
            name: "Asia",
            chip: "Asia",
            coords: [139.6917, 35.6895],
            copy: "Visibilidad global para inversion, proveeduria y manufactura avanzada."
        }
    ];

    const mexicoCities = [
        { name: "CDMX", coords: [-99.1332, 19.4326] },
        { name: "MTY", coords: [-100.3161, 25.6866] },
        { name: "Cancun", coords: [-86.8475, 21.1619] },
        { name: "Oaxaca", coords: [-96.7216, 17.0594] },
        { name: "Tabasco", coords: [-92.9277, 17.9895] },
        { name: "Chiapas", coords: [-93.1131, 16.7516] },
        { name: "Veracruz", coords: [-96.1333, 19.1738] },
        { name: "GDL", coords: [-103.3496, 20.6597] },
        { name: "Puebla", coords: [-98.2062, 19.0414] }
    ];

    const worldLabels = [
        { name: "Canada", coords: [-106.3468, 56.1304] },
        { name: "Estados Unidos", coords: [-95.7129, 37.0902] },
        { name: "Brasil", coords: [-51.9253, -14.235] },
        { name: "Espana", coords: [-3.7492, 40.4637] },
        { name: "Alemania", coords: [10.4515, 51.1657] },
        { name: "China", coords: [104.1954, 35.8617] },
        { name: "Japon", coords: [138.2529, 36.2048] }
    ];

    const scriptPromises = new Map();

    const ready = (callback) => {
        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", callback, { once: true });
        } else {
            callback();
        }
    };

    const loadScript = (src, test) => {
        if (test()) return Promise.resolve();
        if (scriptPromises.has(src)) return scriptPromises.get(src);

        const promise = new Promise((resolve, reject) => {
            const script = document.createElement("script");
            script.src = src;
            script.async = true;
            script.onload = () => test() ? resolve() : reject(new Error(`No cargo ${src}`));
            script.onerror = () => reject(new Error(`No cargo ${src}`));
            document.head.appendChild(script);
        });

        scriptPromises.set(src, promise);
        return promise;
    };

    const loadFirstScript = (urls, test) => urls.reduce(
        (promise, url) => promise.catch(() => loadScript(url, test)),
        Promise.reject()
    );

    const loadDependencies = () => loadFirstScript(D3_URLS, () => Boolean(window.d3))
        .then(() => loadFirstScript(TOPOJSON_URLS, () => Boolean(window.topojson)));

    const loadFirstJson = (urls) => urls.reduce(
        (promise, url) => promise.catch(() => window.d3.json(url).then((data) => {
            if (!data) throw new Error(`No cargo ${url}`);
            return data;
        })),
        Promise.reject()
    );

    const pointFeature = (item, radius = 3.5) => ({
        type: "Feature",
        geometry: { type: "Point", coordinates: item.coords },
        properties: { name: item.name, radius }
    });

    const fallbackYucatan = () => ({
        type: "Feature",
        geometry: {
            type: "Polygon",
            coordinates: [[
                [-90.42, 20.82],
                [-90.03, 21.06],
                [-89.44, 21.32],
                [-88.55, 21.58],
                [-87.55, 21.47],
                [-87.48, 21.1],
                [-87.72, 20.48],
                [-88.08, 19.98],
                [-88.55, 19.76],
                [-89.12, 19.64],
                [-89.66, 20.0],
                [-90.12, 20.35],
                [-90.42, 20.82]
            ]]
        },
        properties: { name: "Yucatan" }
    });

    const findYucatan = (mexicoData) => {
        if (!mexicoData || !mexicoData.objects) return fallbackYucatan();

        const objectKeys = Object.keys(mexicoData.objects);
        const objectKey = objectKeys.find((key) => /adm1|state/i.test(key))
            || objectKeys.find((key) => /mex/i.test(key));
        if (!objectKey) return fallbackYucatan();

        const states = window.topojson.feature(mexicoData, mexicoData.objects[objectKey]).features;
        return states.find((state) => {
            const values = Object.values(state.properties || {}).join(" ").toLowerCase();
            return values.includes("yucatan") || values.includes("yucat");
        }) || fallbackYucatan();
    };

    const setFallback = (section) => {
        section.classList.add("is-fallback");
        const text = section.querySelector("[data-globe-focus-text]");
        const button = section.querySelector("[data-globe-focus]");
        if (text) text.textContent = "Mapa estatico";
        if (button) button.disabled = true;
    };

    const initGlobe = (section, worldData, mexicoData) => {
        const d3 = window.d3;
        const stage = section.querySelector("[data-globe-stage]");
        if (!stage) return;

        stage.replaceChildren();

        let width = Math.max(stage.clientWidth, 320);
        let height = Math.max(stage.clientHeight, 420);
        let baseScale = Math.min(width, height) / 2.22;
        let activeRoute = 0;
        let lastPointer = null;
        const initialRotate = [18, -14];

        const svg = d3.select(stage)
            .append("svg")
            .attr("viewBox", `0 0 ${width} ${height}`)
            .attr("preserveAspectRatio", "xMidYMid meet");

        svg.append("rect")
            .attr("class", "location__event-catcher")
            .attr("width", width)
            .attr("height", height)
            .attr("fill", "transparent");

        const defs = svg.append("defs");
        const gradient = defs.append("radialGradient")
            .attr("id", "locationOcean")
            .attr("cx", "34%")
            .attr("cy", "30%")
            .attr("r", "68%");

        gradient.append("stop").attr("offset", "0%").attr("stop-color", "#ffffff");
        gradient.append("stop").attr("offset", "100%").attr("stop-color", "#e8edf3");

        const shadow = defs.append("filter")
            .attr("id", "locationShadow")
            .attr("x", "-24%")
            .attr("y", "-24%")
            .attr("width", "148%")
            .attr("height", "148%");

        shadow.append("feDropShadow")
            .attr("dx", "0")
            .attr("dy", "18")
            .attr("stdDeviation", "20")
            .attr("flood-opacity", "0.16");

        const projection = d3.geoOrthographic()
            .translate([width / 2, height / 2])
            .scale(baseScale)
            .clipAngle(90)
            .rotate(initialRotate);

        const path = d3.geoPath(projection).pointRadius((d) => d.properties?.radius || 3.5);
        const g = svg.append("g");

        g.append("path")
            .datum({ type: "Sphere" })
            .attr("class", "location__sphere")
            .style("fill", "url(#locationOcean)")
            .style("filter", "url(#locationShadow)");

        const countries = window.topojson.feature(worldData, worldData.objects.countries).features;
        g.append("g")
            .selectAll("path")
            .data(countries)
            .enter()
            .append("path")
            .attr("class", "location__country");

        g.append("path")
            .datum(findYucatan(mexicoData))
            .attr("class", "location__yucatan");

        const routeFeatures = routes.map((route, index) => ({
            type: "Feature",
            geometry: { type: "LineString", coordinates: [yucatanCenter, route.coords] },
            properties: { index }
        }));

        const routeLayer = g.append("g").attr("class", "location__route-layer");
        routeLayer.selectAll(".location__route-line")
            .data(routeFeatures)
            .enter()
            .append("path")
            .attr("class", (d) => `location__route-line${d.properties.index === activeRoute ? " is-active" : ""}`);

        const cityFeatures = mexicoCities.map((city) => pointFeature(city, 2.7));
        g.append("g")
            .selectAll(".location__city")
            .data(cityFeatures)
            .enter()
            .append("path")
            .attr("class", "location__city");

        const destinationFeatures = routes.map((route, index) => ({
            ...pointFeature(route, index === activeRoute ? 4.2 : 3.3),
            properties: { name: route.name, radius: index === activeRoute ? 4.2 : 3.3, index }
        }));

        g.append("path")
            .datum(pointFeature({ name: "Yucatan", coords: yucatanCenter }, 5))
            .attr("class", "location__marker location__marker--origin");

        g.append("g")
            .selectAll(".location__marker--destination")
            .data(destinationFeatures)
            .enter()
            .append("path")
            .attr("class", (d) => `location__marker location__marker--destination${d.properties.index === activeRoute ? " is-active" : ""}`);

        g.append("g")
            .selectAll(".location__label--route")
            .data(destinationFeatures)
            .enter()
            .append("text")
            .attr("class", "location__label location__label--route")
            .text((d) => d.properties.name);

        g.append("g")
            .selectAll(".location__label--world")
            .data(worldLabels.map((label) => pointFeature(label)))
            .enter()
            .append("text")
            .attr("class", "location__label location__label--world")
            .text((d) => d.properties.name);

        g.append("g")
            .selectAll(".location__label--mx")
            .data(cityFeatures)
            .enter()
            .append("text")
            .attr("class", "location__label location__label--mx")
            .text((d) => d.properties.name);

        const isVisible = (coords) => {
            const center = projection.invert([width / 2, height / 2]);
            if (!center) return false;
            return d3.geoDistance(coords, center) < Math.PI / 2 - 0.05;
        };

        const render = () => {
            const currentZoom = projection.scale() / baseScale;

            g.selectAll(".location__sphere, .location__country, .location__yucatan, .location__route-line, .location__city, .location__marker")
                .attr("d", path);

            g.selectAll(".location__route-line")
                .classed("is-active", (d) => d.properties.index === activeRoute);

            g.selectAll(".location__marker--destination")
                .classed("is-active", (d) => d.properties.index === activeRoute)
                .style("opacity", (d) => isVisible(d.geometry.coordinates) ? (d.properties.index === activeRoute ? 1 : 0.72) : 0);

            g.selectAll(".location__label--route")
                .attr("x", (d) => {
                    const point = projection(d.geometry.coordinates);
                    return point ? point[0] + 8 : 0;
                })
                .attr("y", (d) => {
                    const point = projection(d.geometry.coordinates);
                    return point ? point[1] + 4 : 0;
                })
                .style("opacity", (d) => isVisible(d.geometry.coordinates) ? 1 : 0.46);

            g.selectAll(".location__label--world")
                .attr("x", (d) => {
                    const point = projection(d.geometry.coordinates);
                    return point ? point[0] : 0;
                })
                .attr("y", (d) => {
                    const point = projection(d.geometry.coordinates);
                    return point ? point[1] : 0;
                })
                .style("opacity", (d) => isVisible(d.geometry.coordinates) ? 0.92 : 0.36);

            g.selectAll(".location__label--mx")
                .attr("x", (d) => {
                    const point = projection(d.geometry.coordinates);
                    return point ? point[0] + 6 : 0;
                })
                .attr("y", (d) => {
                    const point = projection(d.geometry.coordinates);
                    return point ? point[1] + 3 : 0;
                })
                .style("opacity", (d) => isVisible(d.geometry.coordinates) && currentZoom >= 1.55 ? 1 : 0);
        };

        const zoomBehavior = d3.zoom()
            .scaleExtent([0.82, 5])
            .on("start", (event) => {
                if (event.sourceEvent && /mouse|touch|pointer/.test(event.sourceEvent.type)) {
                    lastPointer = d3.pointer(event, stage);
                }
            })
            .on("zoom", (event) => {
                projection.scale(baseScale * event.transform.k);

                if (event.sourceEvent && /move/.test(event.sourceEvent.type) && lastPointer) {
                    const current = d3.pointer(event, stage);
                    const dx = current[0] - lastPointer[0];
                    const dy = current[1] - lastPointer[1];
                    const sensitivity = 0.26 / Math.max(event.transform.k, 0.85);
                    const rotate = projection.rotate();

                    projection.rotate([
                        rotate[0] + dx * sensitivity,
                        Math.max(-75, Math.min(75, rotate[1] - dy * sensitivity))
                    ]);

                    lastPointer = current;
                }

                render();
            })
            .on("end", () => {
                lastPointer = null;
            });

        svg.call(zoomBehavior);

        const syncZoom = () => {
            const scale = projection.scale() / baseScale;
            svg.call(zoomBehavior.transform, d3.zoomIdentity.scale(scale));
        };

        const animateTo = (coords, scaleMultiplier = 1.8) => {
            const targetScale = baseScale * scaleMultiplier;
            d3.transition()
                .duration(1300)
                .ease(d3.easeCubicInOut)
                .tween("location-rotate", () => {
                    const rotate = d3.interpolate(projection.rotate(), [-coords[0], -coords[1]]);
                    const scale = d3.interpolate(projection.scale(), targetScale);
                    return (t) => {
                        projection.rotate(rotate(t));
                        projection.scale(scale(t));
                        render();
                    };
                })
                .on("end", syncZoom);
        };

        const setRoute = (index, shouldAnimate = true) => {
            const nextIndex = Number.isFinite(index) && routes[index] ? index : 0;
            activeRoute = nextIndex;
            render();

            if (shouldAnimate) {
                const midpoint = d3.geoInterpolate(yucatanCenter, routes[activeRoute].coords)(0.48);
                const scale = window.matchMedia("(max-width: 768px)").matches ? 1.42 : 1.72;
                animateTo(midpoint, scale);
            }
        };

        const focusButton = section.querySelector("[data-globe-focus]");
        const resetButton = section.querySelector("[data-globe-reset]");
        const focusText = section.querySelector("[data-globe-focus-text]");
        const zoomIn = section.querySelector("[data-globe-zoom-in]");
        const zoomOut = section.querySelector("[data-globe-zoom-out]");

        if (focusText) focusText.textContent = "Ubicacion estrategica";
        if (focusButton) {
            focusButton.disabled = false;
            focusButton.addEventListener("click", () => {
                animateTo(yucatanCenter, window.matchMedia("(max-width: 768px)").matches ? 1.9 : 2.16);
                if (focusButton) focusButton.hidden = true;
                if (resetButton) resetButton.hidden = false;
            });
        }

        if (resetButton) {
            resetButton.addEventListener("click", () => {
                d3.transition()
                    .duration(1200)
                    .ease(d3.easeCubicInOut)
                    .tween("location-reset", () => {
                        const rotate = d3.interpolate(projection.rotate(), initialRotate);
                        const scale = d3.interpolate(projection.scale(), baseScale);
                        return (t) => {
                            projection.rotate(rotate(t));
                            projection.scale(scale(t));
                            render();
                        };
                    })
                    .on("end", () => {
                        svg.call(zoomBehavior.transform, d3.zoomIdentity);
                        resetButton.hidden = true;
                        if (focusButton) focusButton.hidden = false;
                    });
            });
        }

        if (zoomIn) zoomIn.addEventListener("click", () => svg.transition().duration(280).call(zoomBehavior.scaleBy, 1.28));
        if (zoomOut) zoomOut.addEventListener("click", () => svg.transition().duration(280).call(zoomBehavior.scaleBy, 0.78));

        const resizeObserver = new ResizeObserver(() => {
            const nextWidth = Math.max(stage.clientWidth, 320);
            const nextHeight = Math.max(stage.clientHeight, 420);
            if (nextWidth === width && nextHeight === height) return;

            const zoom = projection.scale() / baseScale;
            width = nextWidth;
            height = nextHeight;
            baseScale = Math.min(width, height) / 2.22;

            svg.attr("viewBox", `0 0 ${width} ${height}`);
            svg.select(".location__event-catcher")
                .attr("width", width)
                .attr("height", height);
            projection.translate([width / 2, height / 2]).scale(baseScale * zoom);
            render();
        });

        resizeObserver.observe(stage);

        section.classList.add("is-ready");
        setRoute(activeRoute, false);
        render();
    };

    const bootSection = (section) => {
        if (section.dataset.globeLoaded) return;
        section.dataset.globeLoaded = "true";

        loadDependencies()
            .then(() => loadFirstJson(WORLD_URLS))
            .then((worldData) => initGlobe(section, worldData, null))
            .catch((error) => {
                console.error("No se pudo iniciar el mapa interactivo de Yucatan.", error);
                setFallback(section);
            });
    };

    ready(() => {
        const sections = Array.from(document.querySelectorAll("[data-home-location-globe]"));
        if (!sections.length) return;

        if (!("IntersectionObserver" in window)) {
            sections.forEach(bootSection);
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                bootSection(entry.target);
                observer.unobserve(entry.target);
            });
        }, { rootMargin: "280px 0px" });

        sections.forEach((section) => observer.observe(section));
    });
})();
