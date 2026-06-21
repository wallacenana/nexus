(function () {
    const shell = document.querySelector('[data-sidebar-shell]');

    if (shell) {
        const storageKey = 'nexus.sidebar.collapsed';
        const toggle = shell.querySelector('[data-sidebar-toggle]');
        const search = shell.querySelector('[data-sidebar-search]');
        const entries = Array.from(shell.querySelectorAll('[data-nav-entry]'));

        const setCollapsed = (collapsed) => {
            document.body.classList.toggle('sidebar-collapsed', collapsed);

            if (toggle) {
                const label = collapsed ? 'Abrir lateral' : 'Ocultar lateral';
                toggle.setAttribute('aria-label', label);
                toggle.setAttribute('title', label);
            }

            try {
                localStorage.setItem(storageKey, collapsed ? '1' : '0');
            } catch (error) {
                // Storage pode falhar em navegacao privada.
            }
        };

        try {
            setCollapsed(localStorage.getItem(storageKey) === '1');
        } catch (error) {
            setCollapsed(false);
        }

        if (toggle) {
            toggle.addEventListener('click', () => {
                setCollapsed(!document.body.classList.contains('sidebar-collapsed'));
            });
        }

        shell.querySelectorAll('[data-nav-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const entry = button.closest('[data-nav-entry]');
                if (!entry) {
                    return;
                }

                const open = entry.classList.toggle('is-open');
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        });

        if (search) {
            const applyFilter = () => {
                const query = search.value.trim().toLowerCase();

                entries.forEach((entry) => {
                    const text = (entry.textContent || '').toLowerCase();
                    entry.classList.toggle('hidden', query !== '' && !text.includes(query));
                });
            };

            search.addEventListener('input', applyFilter);
            document.addEventListener('keydown', (event) => {
                if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                    event.preventDefault();
                    search.focus();
                }
            });
        }
    }

    const pageSearchForm = document.querySelector('[data-page-search-form]');
    const pageSearchInput = document.querySelector('[data-pages-search]');

    const bulkTableForm = document.querySelector('[data-pages-table-form]');
    if (bulkTableForm) {
        const bulkSelectAll = bulkTableForm.querySelector('[data-bulk-select-all]');
        const bulkItems = Array.from(bulkTableForm.querySelectorAll('[data-bulk-select-item]'));

        if (bulkSelectAll && bulkItems.length > 0) {
            bulkSelectAll.addEventListener('change', () => {
                bulkItems.forEach((item) => {
                    item.checked = bulkSelectAll.checked;
                });
            });

            bulkItems.forEach((item) => {
                item.addEventListener('change', () => {
                    bulkSelectAll.checked = bulkItems.length > 0 && bulkItems.every((entry) => entry.checked);
                });
            });
        }
    }

    const folderCreators = Array.from(document.querySelectorAll('[data-folder-creator]'));
    folderCreators.forEach((creator) => {
        const trigger = creator.querySelector('[data-folder-trigger]');
        const panel = creator.querySelector('[data-folder-panel]');
        const form = creator.querySelector('[data-folder-form]');
        const input = creator.querySelector('[data-folder-input]');
        let idleTimer = null;

        if (!trigger || !panel || !form || !input) {
            return;
        }

        const clearIdleTimer = () => {
            if (idleTimer !== null) {
                window.clearTimeout(idleTimer);
                idleTimer = null;
            }
        };

        const closeCreator = () => {
            clearIdleTimer();
            creator.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
        };

        const scheduleClose = () => {
            clearIdleTimer();
            idleTimer = window.setTimeout(() => {
                if (document.activeElement !== input) {
                    closeCreator();
                }
            }, 5000);
        };

        const openCreator = () => {
            creator.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            scheduleClose();
        };

        trigger.setAttribute('aria-expanded', 'false');

        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            if (creator.classList.contains('is-open')) {
                closeCreator();
                return;
            }

            openCreator();
        });

        panel.addEventListener('pointerdown', (event) => {
            event.stopPropagation();
        });

        input.addEventListener('focus', scheduleClose);
        input.addEventListener('click', scheduleClose);
        input.addEventListener('input', scheduleClose);

        form.addEventListener('submit', () => {
            clearIdleTimer();
        });

        document.addEventListener('pointerdown', (event) => {
            if (!creator.classList.contains('is-open')) {
                return;
            }

            if (!creator.contains(event.target)) {
                closeCreator();
            }
        });
    });

    const builderRoots = Array.from(document.querySelectorAll('[data-page-builder]'));
    let setSidebarTab = () => { };
    if (builderRoots.length > 0) {
        const decodeBase64Utf8 = (encoded) => {
            const binary = atob(encoded);

            if (typeof TextDecoder !== 'undefined') {
                const bytes = Uint8Array.from(binary, (char) => char.charCodeAt(0));
                return new TextDecoder('utf-8').decode(bytes);
            }

            let result = '';
            for (let index = 0; index < binary.length; index += 1) {
                result += `%${binary.charCodeAt(index).toString(16).padStart(2, '0')}`;
            }

            return decodeURIComponent(result);
        };

        const parseBuilderCatalog = (key) => {
            const encoded = String(builderRoots[0]?.dataset?.[key] ?? '').trim();
            if (encoded === '') {
                return null;
            }

            try {
                const decoded = JSON.parse(decodeBase64Utf8(encoded));
                return decoded && typeof decoded === 'object' ? decoded : null;
            } catch (error) {
                return null;
            }
        };

        const escapeHtml = (value) => String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#39;');

        const normalizeIconKey = (value) => {
            const source = String(value ?? '').trim();
            if (source === '') {
                return '';
            }

            const kebab = source
                .replace(/([a-z0-9])([A-Z])/g, '$1-$2')
                .replace(/[_\s]+/g, '-')
                .replace(/-+/g, '-')
                .toLowerCase();

            return kebab;
        };

        const camelizeIconKey = (value) => String(value ?? '')
            .trim()
            .replace(/[_\s]+/g, '-')
            .replace(/-([a-z0-9])/g, (_, char) => String(char).toUpperCase());

        const builderIconCatalog = parseBuilderCatalog('builderIcons') || {};
        const builderIcons = Object.entries(builderIconCatalog).reduce((lookup, [key, icon]) => {
            const name = normalizeIconKey(key);
            if (name === '') {
                return lookup;
            }

            const aliases = new Set([
                String(key).trim(),
                name,
                camelizeIconKey(key),
            ]);
            const markup = `<span class="nx nx-${escapeHtml(name)}" aria-hidden="true"></span>`;

            aliases.forEach((alias) => {
                if (alias !== '') {
                    lookup[alias] = markup;
                }
            });

            return lookup;
        }, {});

        const parseBuilderTypes = () => {
            const encoded = String(builderRoots[0]?.dataset?.builderTypes ?? '').trim();
            if (encoded === '') {
                return null;
            }

            try {
                const decoded = JSON.parse(decodeBase64Utf8(encoded));
                return decoded && typeof decoded === 'object' ? decoded : null;
            } catch (error) {
                return null;
            }
        };
        const builderTypes = parseBuilderTypes() || {};

        const clone = (value) => JSON.parse(JSON.stringify(value));

        const nextItemId = () => {
            if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                return window.crypto.randomUUID();
            }

            return `item_${Math.random().toString(36).slice(2, 10)}${Date.now().toString(36)}`;
        };

        const defaultDocument = () => ({
            version: 1,
            type: 'page',
            settings: {
                layout: 'full',
                amp: true,
                colors: [],
                effects: [],
            },
            blocks: [],
        });

        const createBlock = (type, data = {}) => {
            const safeType = builderTypes[type] ? type : 'text';
            const base = clone(builderTypes[safeType]?.defaults || {});
            return Object.assign({ type: safeType, id: nextItemId() }, base, data);
        };

        const isContainerBlock = (block) => block && block.type === 'container';

        const wrapBlockInContainer = (block) => {
            const container = createBlock('container');
            container.children = [clone(block)];
            return container;
        };

        const insertAtRoot = (block, index = state.blocks.length) => {
            const item = block && block.type === 'container' ? clone(block) : wrapBlockInContainer(block);
            const targetIndex = Math.max(0, Math.min(state.blocks.length, index));
            state.blocks.splice(targetIndex, 0, item);

            return item.type === 'container' && block && block.type === 'container'
                ? [targetIndex]
                : (block && block.type === 'container' ? [targetIndex] : [targetIndex, 0]);
        };

        const normalizeTextTag = (value, fallback = 'p') => {
            const tag = String(value || '').trim().toLowerCase();

            if (tag === 'p') {
                return 'p';
            }

            if (/^h[1-6]$/.test(tag)) {
                return tag;
            }

            return /^h[1-6]$/.test(String(fallback || '').trim().toLowerCase()) ? String(fallback).trim().toLowerCase() : 'p';
        };

        const normalizeTypographyFields = (normalized, defaults = {}) => {
            const numberFields = [
                'font_size',
                'line_height',
                'letter_spacing',
                'word_spacing',
            ];

            const unitFields = [
                'font_size_unit',
                'line_height_unit',
                'letter_spacing_unit',
                'word_spacing_unit',
            ];

            const textFields = [
                'font_family',
                'font_weight',
                'text_transform',
                'font_style',
                'text_decoration',
                'text_align',
            ];

            numberFields.forEach((field) => {
                const fallback = defaults[field];
                const parsed = Number.parseFloat(normalized?.[field]);
                normalized[field] = Number.isFinite(parsed) ? parsed : (Number.isFinite(Number.parseFloat(fallback)) ? Number.parseFloat(fallback) : fallback);
            });

            unitFields.forEach((field) => {
                const fallback = String(defaults[field] ?? '');
                normalized[field] = String(normalized?.[field] ?? fallback).trim() || fallback;
            });

            textFields.forEach((field) => {
                const fallback = String(defaults[field] ?? '');
                normalized[field] = String(normalized?.[field] ?? fallback).trim() || fallback;
            });

            return normalized;
        };

        const prepareBackgroundFields = (normalized) => {
            const modeOptions = ['solid', 'gradient', 'image'];
            const gradientTypes = ['linear', 'radial'];
            const imageSizes = ['cover', 'contain', 'auto'];
            const imagePositions = [
                'left top',
                'left center',
                'left bottom',
                'center top',
                'center center',
                'center bottom',
                'right top',
                'right center',
                'right bottom',
            ];
            const imageRepeats = ['no-repeat', 'repeat', 'repeat-x', 'repeat-y'];
            const imageAttachments = ['scroll', 'fixed', 'local'];
            const blendModes = ['normal', 'multiply', 'screen', 'overlay', 'darken', 'lighten'];
            const boxOptions = ['border-box', 'padding-box', 'content-box'];

            const mode = String(normalized?.background_mode ?? 'solid').trim();
            normalized.background_mode = modeOptions.includes(mode) ? mode : 'solid';
            normalized.background_color = String(normalized?.background_color ?? '').trim();
            normalized.background_gradient_type = gradientTypes.includes(String(normalized?.background_gradient_type ?? 'linear').trim())
                ? String(normalized?.background_gradient_type ?? 'linear').trim()
                : 'linear';
            normalized.background_gradient_angle = Math.max(0, Math.min(360, Number.parseInt(normalized?.background_gradient_angle ?? 135, 10) || 135));
            normalized.background_gradient_from = String(normalized?.background_gradient_from ?? '').trim();
            normalized.background_gradient_to = String(normalized?.background_gradient_to ?? '').trim();
            normalized.background_image = String(normalized?.background_image ?? '').trim();
            normalized.background_image_size = imageSizes.includes(String(normalized?.background_image_size ?? 'cover').trim())
                ? String(normalized?.background_image_size ?? 'cover').trim()
                : 'cover';
            normalized.background_image_position = imagePositions.includes(String(normalized?.background_image_position ?? 'center center').trim())
                ? String(normalized?.background_image_position ?? 'center center').trim()
                : 'center center';
            normalized.background_image_repeat = imageRepeats.includes(String(normalized?.background_image_repeat ?? 'no-repeat').trim())
                ? String(normalized?.background_image_repeat ?? 'no-repeat').trim()
                : 'no-repeat';
            normalized.background_image_attachment = imageAttachments.includes(String(normalized?.background_image_attachment ?? 'scroll').trim())
                ? String(normalized?.background_image_attachment ?? 'scroll').trim()
                : 'scroll';
            normalized.background_blend_mode = blendModes.includes(String(normalized?.background_blend_mode ?? 'normal').trim())
                ? String(normalized?.background_blend_mode ?? 'normal').trim()
                : 'normal';
            normalized.background_image_origin = boxOptions.includes(String(normalized?.background_image_origin ?? 'padding-box').trim())
                ? String(normalized?.background_image_origin ?? 'padding-box').trim()
                : 'padding-box';
            normalized.background_image_clip = boxOptions.includes(String(normalized?.background_image_clip ?? 'border-box').trim())
                ? String(normalized?.background_image_clip ?? 'border-box').trim()
                : 'border-box';
            normalized.background_overlay_color = String(normalized?.background_overlay_color ?? '').trim();
            normalized.background_overlay_opacity = Math.max(0, Math.min(100, Number.parseInt(normalized?.background_overlay_opacity ?? 0, 10) || 0));

            if (normalized.background_mode === 'solid' && normalized.background_color === '' && normalized.background_gradient_from === '' && normalized.background_gradient_to === '' && normalized.background_image !== '') {
                normalized.background_mode = 'image';
            } else if (normalized.background_mode === 'solid' && normalized.background_color === '' && (normalized.background_gradient_from !== '' || normalized.background_gradient_to !== '')) {
                normalized.background_mode = 'gradient';
            }

            return normalized;
        };

        const buildTypographyCssRules = (block, baseOnly = false) => {
            const source = block && typeof block === 'object' ? block : {};
            const rules = [
                'font-family:var(--font-sans, \'Google Sans Flex\', Arial, sans-serif)',
                'font-optical-sizing:auto',
                'color:inherit',
                'text-rendering:optimizeLegibility',
            ];

            const fontFamily = String(source.font_family || '').trim();
            if (fontFamily !== '' && fontFamily !== "var(--font-sans, 'Google Sans Flex', Arial, sans-serif)") {
                rules.push(`font-family:${fontFamily}`);
            }

            const fontStyle = String(source.font_style || '').trim();
            if (fontStyle !== '') {
                rules.push(`font-style:${fontStyle}`);
            }

            if (baseOnly) {
                return rules;
            }

            const tag = normalizeTextTag(source.tag || 'p', 'p');
            const preset = ({
                h1: { font_size: 'clamp(2.5rem, 4vw, 4.5rem)', font_weight: '800', line_height: '1.05', letter_spacing: '-0.04em' },
                h2: { font_size: 'clamp(2rem, 3vw, 3.25rem)', font_weight: '800', line_height: '1.08', letter_spacing: '-0.03em' },
                h3: { font_size: 'clamp(1.6rem, 2.4vw, 2.5rem)', font_weight: '700', line_height: '1.12', letter_spacing: '-0.02em' },
                h4: { font_size: 'clamp(1.35rem, 2vw, 1.9rem)', font_weight: '700', line_height: '1.2', letter_spacing: '-0.015em' },
                h5: { font_size: '1.125rem', font_weight: '700', line_height: '1.25', letter_spacing: '-0.01em' },
                h6: { font_size: '1rem', font_weight: '700', line_height: '1.3', letter_spacing: '0' },
                p: { font_size: '1rem', font_weight: '400', line_height: '1.65', letter_spacing: '0' },
            })[tag] || {
                font_size: '1rem',
                font_weight: '400',
                line_height: '1.65',
                letter_spacing: '0',
            };

            const normalizeDimension = (valueKey, unitKey, fallback) => {
                const rawValue = String(source?.[valueKey] ?? '').trim();
                if (rawValue === '') {
                    return fallback;
                }

                const rawUnit = String(source?.[unitKey] ?? '').trim();
                if (rawUnit === '' || rawUnit === 'unitless') {
                    return rawValue;
                }

                return `${rawValue}${rawUnit}`;
            };

            rules.push(`font-size:${normalizeDimension('font_size', 'font_size_unit', String(preset.font_size))}`);
            rules.push(`font-weight:${String(source.font_weight || preset.font_weight)}`);
            rules.push(`line-height:${normalizeDimension('line_height', 'line_height_unit', String(preset.line_height))}`);

            const letterSpacing = normalizeDimension('letter_spacing', 'letter_spacing_unit', String(preset.letter_spacing || ''));
            if (letterSpacing !== '') {
                rules.push(`letter-spacing:${letterSpacing}`);
            }

            const wordSpacing = normalizeDimension('word_spacing', 'word_spacing_unit', '');
            if (wordSpacing !== '') {
                rules.push(`word-spacing:${wordSpacing}`);
            }

            const textTransform = String(source.text_transform || '').trim().toLowerCase();
            if (['none', 'uppercase', 'lowercase', 'capitalize'].includes(textTransform)) {
                rules.push(`text-transform:${textTransform}`);
            }

            const textDecoration = String(source.text_decoration || '').trim().toLowerCase();
            if (['none', 'underline', 'line-through', 'overline'].includes(textDecoration)) {
                rules.push(`text-decoration:${textDecoration}`);
            }

            const textAlign = String(source.text_align || '').trim().toLowerCase();
            if (['left', 'center', 'right', 'justify'].includes(textAlign)) {
                rules.push(`text-align:${textAlign}`);
            }

            return rules;
        };

        const buildBackgroundCssRules = (block) => {
            const normalized = prepareBackgroundFields(Object.assign({}, block));
            const rules = [];
            const overlayColor = String(normalized.background_overlay_color || '').trim();
            const overlayOpacity = Math.max(0, Math.min(100, Number.parseInt(normalized.background_overlay_opacity, 10) || 0)) / 100;
            const buildOverlayLayer = () => {
                if (overlayColor === '' || overlayOpacity <= 0) {
                    return '';
                }

                const color = normalizeHexColor(overlayColor, '');
                if (!color) {
                    return '';
                }

                if (/^#[0-9a-f]{3}$/i.test(color)) {
                    const hex = color.slice(1);
                    const r = Number.parseInt(hex[0] + hex[0], 16);
                    const g = Number.parseInt(hex[1] + hex[1], 16);
                    const b = Number.parseInt(hex[2] + hex[2], 16);
                    return `linear-gradient(rgba(${r},${g},${b},${overlayOpacity}), rgba(${r},${g},${b},${overlayOpacity}))`;
                }

                if (/^#[0-9a-f]{6}$/i.test(color)) {
                    const hex = color.slice(1);
                    const r = Number.parseInt(hex.slice(0, 2), 16);
                    const g = Number.parseInt(hex.slice(2, 4), 16);
                    const b = Number.parseInt(hex.slice(4, 6), 16);
                    return `linear-gradient(rgba(${r},${g},${b},${overlayOpacity}), rgba(${r},${g},${b},${overlayOpacity}))`;
                }

                return '';
            };
            const overlayLayer = buildOverlayLayer();

            switch (String(normalized.background_mode || 'solid')) {
                case 'gradient': {
                    const from = String(normalized.background_gradient_from || '').trim();
                    const to = String(normalized.background_gradient_to || '').trim();
                    const angle = Math.max(0, Math.min(360, Number.parseInt(normalized.background_gradient_angle, 10) || 135));
                    const gradientType = String(normalized.background_gradient_type || 'linear');
                    if (from !== '' || to !== '') {
                        const gradient = gradientType === 'radial'
                            ? `radial-gradient(circle at center, ${from !== '' ? from : 'transparent'}, ${to !== '' ? to : 'transparent'})`
                            : `linear-gradient(${angle}deg, ${from !== '' ? from : 'transparent'}, ${to !== '' ? to : 'transparent'})`;
                        if (overlayLayer !== '') {
                            rules.push(`background-image:${overlayLayer}, ${gradient}`);
                        } else {
                            rules.push(`background-image:${gradient}`);
                        }
                    }
                    break;
                }
                case 'image': {
                    const image = String(normalized.background_image || '').trim();
                    if (image !== '') {
                        const imageLayer = `url("${image}")`;
                        rules.push(`background-image:${overlayLayer !== '' ? `${overlayLayer}, ${imageLayer}` : imageLayer}`);
                        rules.push(`background-size:${String(normalized.background_image_size || 'cover')}`);
                        rules.push(`background-position:${String(normalized.background_image_position || 'center center')}`);
                        rules.push(`background-repeat:${String(normalized.background_image_repeat || 'no-repeat')}`);
                        rules.push(`background-attachment:${String(normalized.background_image_attachment || 'scroll')}`);
                        rules.push(`background-origin:${String(normalized.background_image_origin || 'padding-box')}`);
                        rules.push(`background-clip:${String(normalized.background_image_clip || 'border-box')}`);
                        if (String(normalized.background_blend_mode || 'normal') !== 'normal') {
                            rules.push(`background-blend-mode:${String(normalized.background_blend_mode || 'normal')}`);
                        }
                    }
                    break;
                }
                case 'solid':
                default: {
                    const color = String(normalized.background_color || '').trim();
                    if (color !== '') {
                        rules.push(`background-color:${color}`);
                    }
                    if (overlayLayer !== '') {
                        rules.push(`background-image:${overlayLayer}`);
                    }
                    break;
                }
            }

            return rules;
        };

        const normalizeBlock = (block) => {
            const aliases = {
                section: 'container',
                column: 'container',
                heading: 'text',
            };
            const incomingType = String(block?.type || 'text');
            const type = builderTypes[aliases[incomingType] || incomingType] ? (aliases[incomingType] || incomingType) : 'text';
            const normalized = createBlock(type, block ?? {});
            normalized.id = String(normalized.id ?? '').trim() || nextItemId();

            if (type === 'container') {
                normalized.tag = ['div', 'section'].includes(normalized.tag) ? normalized.tag : 'div';
                normalized.display = ['block', 'flex', 'grid'].includes(normalized.display ?? normalized.layout) ? String(normalized.display ?? normalized.layout) : 'flex';
                normalized.layout = normalized.display;
                normalized.direction = ['row', 'row-reverse', 'column', 'column-reverse'].includes(normalized.direction) ? String(normalized.direction) : 'column';
                normalized.justify_content = ['flex-start', 'center', 'flex-end', 'space-between', 'space-around', 'space-evenly'].includes(normalized.justify_content) ? String(normalized.justify_content) : 'flex-start';
                normalized.align_items = ['stretch', 'flex-start', 'center', 'flex-end', 'baseline'].includes(normalized.align_items) ? String(normalized.align_items) : 'stretch';
                normalized.gap = Math.max(0, Number.parseInt(normalized.gap, 10) || 16);
                const hasWidthValue = !(normalized.width_value === undefined || normalized.width_value === null || String(normalized.width_value).trim() === '');
                const hasWidthUnit = !(normalized.width_unit === undefined || normalized.width_unit === null || String(normalized.width_unit).trim() === '');
                let widthValue = normalized.width_value;
                let widthUnit = hasWidthUnit ? String(normalized.width_unit || '').trim() : (normalized.tag === 'section' ? '%' : 'px');
                const legacyWidth = String(normalized.width ?? '').trim();
                const widthMatch = legacyWidth.match(/^(\d+(?:\.\d+)?)(%|px|em|rem|vw)?$/);
                if (widthMatch) {
                    if (!hasWidthValue) {
                        widthValue = widthMatch[1];
                    }
                    if (!hasWidthUnit && widthMatch[2]) {
                        widthUnit = widthMatch[2];
                    }
                }
                const widthMax = getUnitRangeMax(widthUnit, 1920);
                widthValue = Math.max(0, Math.min(widthMax, Number.parseInt(widthValue, 10) || (normalized.tag === 'section' ? 100 : 100)));
                if (normalized.tag === 'section' && widthValue <= 0) {
                    widthValue = 100;
                }
                if (!['%', 'px', 'em', 'rem', 'vw'].includes(widthUnit)) {
                    widthUnit = normalized.tag === 'section' ? '%' : 'px';
                }
                normalized.width_value = widthValue;
                normalized.width_unit = widthUnit;
                normalized.width = normalized.tag === 'section' ? '100%' : `${widthValue}${widthUnit}`;
                prepareBackgroundFields(normalized);
                normalized.padding = String(normalized.padding ?? '').trim();
                normalized.margin = String(normalized.margin ?? '').trim();
                normalized.border = String(normalized.border ?? '').trim();
                normalized.title = String(normalized.title ?? normalized.text ?? '').trim();
                normalized.content = String(normalized.content ?? '').trim();
                normalized.children = Array.isArray(normalized.children) ? normalized.children.map(normalizeBlock) : [];
            } else if (type === 'text') {
                if (normalized.level !== undefined && normalized.level !== null && String(normalized.level).trim() !== '') {
                    normalized.tag = normalizeTextTag(normalized.tag || `h${Number.parseInt(normalized.level, 10) || 2}`, `h${Number.parseInt(normalized.level, 10) || 2}`);
                } else {
                    normalized.tag = normalizeTextTag(normalized.tag || 'p', 'p');
                }
                normalized.content = String(normalized.content ?? normalized.text ?? '');
                normalized.text_align = ['left', 'center', 'right', 'justify'].includes(String(normalized.text_align ?? 'left')) ? String(normalized.text_align ?? 'left') : 'left';
                prepareBackgroundFields(normalized);
                normalizeTypographyFields(normalized, getTypographyDefaults(normalized));
                delete normalized.level;
            } else if (type === 'html') {
                normalized.content = String(normalized.content ?? normalized.text ?? '');
            } else if (type === 'image') {
                normalized.src = String(normalized.src ?? '').trim();
                normalized.alt = String(normalized.alt ?? '').trim();
                normalized.caption = String(normalized.caption ?? '').trim();
                normalized.width = Math.max(1, Number.parseInt(normalized.width, 10) || 1200);
                normalized.height = Math.max(1, Number.parseInt(normalized.height, 10) || 675);
            } else if (type === 'button') {
                normalized.label = String(normalized.label ?? normalized.text ?? '').trim();
                normalized.url = String(normalized.url ?? '').trim();
                normalized.variant = ['primary', 'ghost', 'soft'].includes(normalized.variant) ? normalized.variant : 'primary';
                normalized.target = normalized.target === '_blank' ? '_blank' : '_self';
                prepareBackgroundFields(normalized);
                normalizeTypographyFields(normalized, getTypographyDefaults(Object.assign({}, normalized, { type: 'button' })));
            } else if (type === 'spacer') {
                normalized.height = Math.max(0, Number.parseInt(normalized.height, 10) || 32);
            }

            normalized.css_class = String(normalized.css_class ?? '').trim();
            normalized.custom_css = String(normalized.custom_css ?? '').trim();

            return normalized;
        };

        const getItemClassName = (block) => {
            const normalized = normalizeBlock(block);
            const baseClass = {
                container: 'nexus-div-default',
                heading: 'nexus-text-default',
                text: 'nexus-text-default',
                html: 'nexus-html-default',
                image: 'nexus-image-default',
                button: 'nexus-button-default',
                spacer: 'nexus-spacer-default',
            }[normalized.type] || `nexus-${normalized.type}-default`;
            const itemClass = (() => {
                const rawId = String(normalized.id || nextEditorItemId());
                const slug = rawId.toLowerCase().replace(/[^a-z0-9_-]+/g, '-').replace(/^-+|-+$/g, '');
                return `nx-item-${slug || rawId}`;
            })();
            const utilityClasses = String(normalized.css_class ?? '').trim();
            const classes = [baseClass, itemClass, utilityClasses].filter(Boolean).join(' ').trim();

            return classes || baseClass;
        };

        const getItemInnerClassName = (block) => {
            const normalized = normalizeBlock(block);
            const rawId = String(normalized.id || nextEditorItemId());
            const slug = rawId.toLowerCase().replace(/[^a-z0-9_-]+/g, '-').replace(/^-+|-+$/g, '');
            return `nx-item-${slug || rawId}__inner`;
        };

        const getItemTagName = (block) => {
            const normalized = normalizeBlock(block);

            if (normalized.type === 'container') {
                return ['div', 'section'].includes(normalized.tag) ? normalized.tag : 'div';
            }

            if (normalized.type === 'heading' || normalized.type === 'text') {
                const tag = String(normalized.tag || '').trim().toLowerCase();
                if (/^h[1-6]$/.test(tag) || tag === 'p') {
                    return tag;
                }

                if (normalized.type === 'heading') {
                    const level = Math.max(1, Math.min(6, normalized.level || 2));
                    return `h${level}`;
                }

                return 'p';
            }

            if (normalized.type === 'button') {
                return 'a';
            }

            if (normalized.type === 'image') {
                return 'figure';
            }

            return 'div';
        };

        const getItemAttributes = (block, path, extra = {}) => {
            const normalized = normalizeBlock(block);
            const attrs = [
                `class="${escapeHtml(getItemClassName(normalized))}"`,
                `data-item-id="${escapeHtml(normalized.id || '')}"`,
                'data-builder-block',
                `data-builder-path="${escapeHtml(pathToString(path))}"`,
                `data-builder-type="${escapeHtml(normalized.type)}"`,
                'draggable="true"',
            ];

            if (extra.selected) {
                attrs.push('data-builder-selected="1"');
            }

            if (extra.dragging) {
                attrs.push('data-builder-dragging="1"');
            }

            if (extra.dropPosition) {
                attrs.push(`data-builder-drop-position="${escapeHtml(extra.dropPosition)}"`);
            }

            if (extra.empty) {
                attrs.push('data-builder-empty="1"');
            }

            return attrs.join(' ');
        };

        const getBlockDisplayTitle = (block, fallback = '') => {
            const normalized = normalizeBlock(block);
            const typeLabel = builderTypes[normalized.type]?.label || normalized.type || fallback;

            return String(
                normalized.title
                || normalized.label
                || normalized.text
                || normalized.alt
                || typeLabel
                || fallback
            ).trim() || typeLabel || fallback;
        };

        const normalizePath = (value) => {
            if (Array.isArray(value)) {
                return value
                    .map((entry) => Number.parseInt(String(entry), 10))
                    .filter((entry) => Number.isInteger(entry) && entry >= 0);
            }

            if (typeof value === 'string' && value.trim() !== '') {
                return value
                    .split('.')
                    .map((entry) => Number.parseInt(entry, 10))
                    .filter((entry) => Number.isInteger(entry) && entry >= 0);
            }

            return [];
        };

        const pathToString = (path) => normalizePath(path).join('.');

        const isSamePath = (left, right) => pathToString(left) === pathToString(right);

        const resolvePath = (path) => {
            const parts = normalizePath(path);
            if (parts.length === 0) {
                return null;
            }

            let list = state.blocks;
            let block = null;
            for (let index = 0; index < parts.length; index += 1) {
                const currentIndex = parts[index];
                if (!Array.isArray(list) || currentIndex < 0 || currentIndex >= list.length) {
                    return null;
                }

                block = list[currentIndex];
                if (index < parts.length - 1) {
                    const normalized = normalizeBlock(block);
                    list = Array.isArray(normalized.children) ? normalized.children : [];
                }
            }

            return {
                path: parts,
                list,
                index: parts[parts.length - 1],
                block,
            };
        };

        const getSelectedBlock = () => {
            const resolved = resolvePath(selectedPath);
            return resolved ? resolved.block : null;
        };

        const getSelectedParentList = () => {
            const path = normalizePath(selectedPath);
            if (path.length === 0) {
                return state.blocks;
            }

            if (path.length === 1) {
                return state.blocks;
            }

            const parentPath = path.slice(0, -1);
            const resolved = resolvePath(parentPath);
            if (!resolved) {
                return state.blocks;
            }

            const parentBlock = normalizeBlock(resolved.block);
            if (!isContainerBlock(parentBlock)) {
                return state.blocks;
            }

            return Array.isArray(parentBlock.children) ? parentBlock.children : [];
        };

        const normalizeDocument = (document) => {
            let current = document;

            if (typeof current === 'string') {
                const raw = current.trim();
                if (raw === '') {
                    current = defaultDocument();
                } else {
                    try {
                        current = JSON.parse(raw);
                    } catch (_error) {
                        current = Object.assign(defaultDocument(), {
                            blocks: [createBlock('html', { content: current })],
                        });
                    }
                }
            }

            if (Array.isArray(current)) {
                current = Object.assign(defaultDocument(), { blocks: current });
            }

            if (!current || typeof current !== 'object') {
                current = defaultDocument();
            }

            const normalized = defaultDocument();
            normalized.version = Number.parseInt(current.version, 10) || 1;
            normalized.type = String(current.type ?? 'page');
            normalized.settings = Object.assign({}, normalized.settings, current.settings && typeof current.settings === 'object' ? current.settings : {});
            normalized.blocks = Array.isArray(current.blocks) ? current.blocks.map((block) => {
                const normalizedBlock = normalizeBlock(block);
                if (normalizedBlock && normalizedBlock.type !== 'container') {
                    const wrapper = createBlock('container');
                    wrapper.children = [normalizedBlock];
                    return wrapper;
                }

                return normalizedBlock;
            }) : [];

            return normalized;
        };

        const renderPreviewBlock = (block, childrenHtml = '', path = [], options = {}) => {
            const normalized = normalizeBlock(block);
            const itemId = escapeHtml(normalized.id || '');
            const itemClass = escapeHtml(getItemClassName(normalized));
            const innerClass = escapeHtml(getItemInnerClassName(normalized));

            if (normalized.type === 'container') {
                const content = escapeHtml(normalized.content || '').replace(/\n/g, '<br>');
                const tag = ['div', 'section'].includes(normalized.tag) ? normalized.tag : 'div';
                const isEditor = Boolean(options && options.editor);
                const isEmpty = content === '' && childrenHtml === '';
                const emptyButton = isEditor && isEmpty
                    ? `<div class="builder-empty-inline"><button class="builder-empty-add builder-empty-add--inline" type="button" draggable="false" data-builder-action="open-items" aria-label="Adicionar widget" title="Adicionar widget">${builderIcons.plus}</button></div>`
                    : '';
                return `<${tag} class="${itemClass}" data-item-id="${itemId}"><div class="nexus-div-default__inner ${innerClass}">${content}${childrenHtml}${emptyButton}</div></${tag}>`;
            }

            if (normalized.type === 'text') {
                const tag = normalized.tag && /^h[1-6]$|^p$/.test(String(normalized.tag)) ? String(normalized.tag) : 'p';
                const content = String(normalized.content || '');
                const editable = options && options.editor
                    ? ' contenteditable="true" spellcheck="false" data-builder-inline-edit="text"'
                    : '';
                return `<${tag} class="${itemClass}" data-item-id="${itemId}"${editable}>${escapeHtml(content).replace(/\n/g, '<br>')}</${tag}>`;
            }

            if (normalized.type === 'image') {
                if (normalized.src === '') {
                    return '';
                }

                return `<figure class="${itemClass}" data-item-id="${itemId}"><img src="${escapeHtml(normalized.src)}" alt="${escapeHtml(normalized.alt)}" width="${escapeHtml(normalized.width)}" height="${escapeHtml(normalized.height)}" loading="lazy" decoding="async">${normalized.caption !== '' ? `<figcaption>${escapeHtml(normalized.caption)}</figcaption>` : ''}</figure>`;
            }

            if (normalized.type === 'button') {
                if (normalized.label === '' || normalized.url === '') {
                    return '';
                }

                return `<a href="${escapeHtml(normalized.url)}" class="${itemClass} nx-builder-button--${escapeHtml(normalized.variant || 'primary')}" data-item-id="${itemId}"${normalized.target === '_blank' ? ' target="_blank" rel="noreferrer noopener"' : ''}>${escapeHtml(normalized.label)}</a>`;
            }

            if (normalized.type === 'spacer') {
                return normalized.height > 0 ? `<div class="${itemClass}" data-item-id="${itemId}"></div>` : '';
            }

            if (normalized.type === 'html') {
                return normalized.content ? `<div class="${itemClass}" data-item-id="${itemId}">${normalized.content}</div>` : '';
            }

            return normalized.content ? `<div class="${itemClass}" data-item-id="${itemId}">${escapeHtml(normalized.content).replace(/\n/g, '<br>')}</div>` : '';
        };

        function getBuilderItemClassName(block) {
            const normalized = normalizeBlock(block);
            const rawId = String(normalized.id || nextEditorItemId());
            const slug = rawId.toLowerCase().replace(/[^a-z0-9_-]+/g, '-').replace(/^-+|-+$/g, '');
            return `nx-item-${slug || rawId}`;
        }

        const buildEditorBlockCssRules = (block) => {
            if (!block || typeof block !== 'object') {
                return '';
            }

            const normalizedType = String(block.type || 'text');
            const selector = `.${getBuilderItemClassName(block)}`;
            const innerSelector = `.${getItemInnerClassName(block)}`;
            const rules = [];
            const innerRules = [];

            if (normalizedType === 'container') {
                const tag = ['div', 'section'].includes(String(block.tag || 'div')) ? String(block.tag || 'div') : 'div';
                const display = ['block', 'flex', 'grid'].includes(String(block.display || block.layout || 'flex')) ? String(block.display || block.layout || 'flex') : 'flex';
                const widthUnit = ['%', 'px', 'em', 'rem', 'vw'].includes(String(block.width_unit || '')) ? String(block.width_unit || '') : (tag === 'section' ? '%' : 'px');
                const widthMax = getUnitRangeMax(widthUnit, 1920);
                const widthValue = Math.max(0, Math.min(widthMax, Number.parseInt(block.width_value, 10) || 0));
                const width = widthValue > 0 ? `${widthValue}${widthUnit}` : '';
                rules.push('display:block');

                if (tag === 'section') {
                    const sectionWidth = width || '100%';
                    rules.push('width:100%');
                    innerRules.push('width:100%');
                    innerRules.push(`max-width:${sectionWidth}`);
                    innerRules.push('margin-left:auto');
                    innerRules.push('margin-right:auto');
                } else if (width !== '') {
                    rules.push(`width:${width}`);
                    innerRules.push('width:100%');
                } else {
                    rules.push('width:100%');
                    innerRules.push('width:100%');
                }

                const padding = String(block.padding || '').trim();
                const margin = String(block.margin || '').trim();
                const border = String(block.border || '').trim();
                rules.push(...buildBackgroundCssRules(block));

                if (padding !== '') {
                    rules.push(`padding:${padding}`);
                }

                if (margin !== '') {
                    rules.push(`margin:${margin}`);
                }

                if (border !== '') {
                    rules.push(`border:${border}`);
                }

                if (display === 'flex') {
                    innerRules.push('display:flex');
                    innerRules.push(`flex-direction:${String(block.direction || 'column')}`);
                    innerRules.push(`justify-content:${String(block.justify_content || 'flex-start')}`);
                    innerRules.push(`align-items:${String(block.align_items || 'stretch')}`);
                } else if (display === 'block') {
                    innerRules.push('display:block');
                    innerRules.push(`text-align:${String(block.text_align || 'left')}`);
                } else if (display === 'grid') {
                    innerRules.push('display:grid');
                    innerRules.push(`grid-template-columns:${String(block.grid_template_columns || 'repeat(auto-fit,minmax(240px,1fr))')}`);
                    innerRules.push(`justify-items:${String(block.justify_items || 'stretch')}`);
                    innerRules.push(`align-items:${String(block.align_items || 'stretch')}`);
                }

                innerRules.push(...buildTypographyCssRules(block, true));

                const hasChildren = Array.isArray(block.children) && block.children.length > 0;
                const hasContent = String(block.content || '').trim() !== '';
                rules.push((hasChildren || hasContent) ? 'min-height:0' : 'min-height:80px');

                const gap = Math.max(0, Number.parseInt(block.gap, 10) || 16);
                if (gap > 0 && (display === 'flex' || display === 'grid')) {
                    innerRules.push(`gap:${gap}px`);
                }
            }

            if (normalizedType === 'text') {
                rules.push('margin:0');
                rules.push(...buildBackgroundCssRules(block));
                rules.push(...buildTypographyCssRules(block));
            }

            if (normalizedType === 'button') {
                rules.push(...buildBackgroundCssRules(block));
                rules.push(...buildTypographyCssRules(block));
            }

            if (normalizedType === 'spacer') {
                rules.push('display:block');
                const height = Math.max(0, Number.parseInt(block.height, 10) || 32);
                if (height > 0) {
                    rules.push(`height:${height}px`);
                }
            }

            if (rules.length === 0 && innerRules.length === 0) {
                return '';
            }

            const output = [];
            if (rules.length > 0) {
                output.push(`${selector}{${rules.join(';')};}`);
            }

            if (innerRules.length > 0) {
                output.push(`${selector} > ${innerSelector}{${innerRules.join(';')};}`);
            }

            return output.join('\n');
        };

        const renderBuilderStylesFromBlocks = (blocks) => {
            if (!Array.isArray(blocks) || blocks.length === 0) {
                return '';
            }

            return blocks.map((block) => {
                const normalized = normalizeBlock(block);
                const currentRules = buildEditorBlockCssRules(normalized);
                const childRules = Array.isArray(normalized.children) && normalized.children.length > 0
                    ? renderBuilderStylesFromBlocks(normalized.children)
                    : '';

                return [currentRules, childRules].filter(Boolean).join('\n');
            }).filter(Boolean).join('\n');
        };

        const renderField = (label, name, value, placeholder = '', options = {}) => `
            <label class="nx-field builder-properties-field">
                <span class="nx-label">${escapeHtml(label)}</span>
                <input
                    class="nx-input"
                    type="${escapeHtml(String(options?.type || 'text'))}"
                    ${options?.min !== undefined && options?.min !== null ? `min="${escapeHtml(options.min)}"` : ''}
                    ${options?.max !== undefined && options?.max !== null ? `max="${escapeHtml(options.max)}"` : ''}
                    ${options?.step !== undefined && options?.step !== null ? `step="${escapeHtml(options.step)}"` : ''}
                    ${options?.inputmode ? `inputmode="${escapeHtml(options.inputmode)}"` : ''}
                    data-builder-property="${escapeHtml(name)}"
                    value="${escapeHtml(value)}"
                    placeholder="${escapeHtml(placeholder)}">
            </label>`;

        const normalizeHexColor = (value, fallback = '#000000') => {
            let color = String(value ?? '').trim();
            if (color === '') {
                return fallback;
            }

            if (/^#[0-9a-f]{3}$/i.test(color)) {
                const hex = color.slice(1);
                return `#${hex[0]}${hex[0]}${hex[1]}${hex[1]}${hex[2]}${hex[2]}`.toLowerCase();
            }

            if (/^#[0-9a-f]{6}$/i.test(color)) {
                return color.toLowerCase();
            }

            const rgbaMatch = color.match(/^rgba?\(\s*(\d{1,3})\s*[, ]\s*(\d{1,3})\s*[, ]\s*(\d{1,3})(?:\s*[,/]\s*([0-9.]+)\s*)?\)$/i);
            if (rgbaMatch) {
                const clamp = (number) => Math.max(0, Math.min(255, Number.parseInt(number, 10) || 0));
                const r = clamp(rgbaMatch[1]);
                const g = clamp(rgbaMatch[2]);
                const b = clamp(rgbaMatch[3]);
                return `#${[r, g, b].map((part) => part.toString(16).padStart(2, '0')).join('')}`;
            }

            return fallback;
        };

        const buildSpacingCssValue = (block, prefix) => {
            const sides = ['top', 'right', 'bottom', 'left'];
            const unit = String(block?.[`${prefix}_unit`] ?? '').trim();
            const spacingUnit = ['px', '%', 'em', 'rem', 'vw'].includes(unit) ? unit : 'px';
            const hasSideValues = sides.some((side) => {
                const raw = block?.[`${prefix}_${side}`];
                return raw !== undefined && raw !== null && String(raw).trim() !== '';
            });
            const legacy = String(block?.[prefix] ?? '').trim();

            if (!hasSideValues) {
                return legacy;
            }

            const values = sides.map((side) => {
                const parsed = Number.parseInt(block?.[`${prefix}_${side}`], 10);
                return Number.isFinite(parsed) ? Math.max(0, parsed) : 0;
            });

            return values.map((value) => `${value}${spacingUnit}`).join(' ');
        };

        const renderColorField = (label, name, value, fallback = '#000000') => {
            const textValue = String(value ?? '').trim();
            const colorValue = normalizeHexColor(textValue, fallback);

            return `
                <label class="nx-field builder-properties-field builder-color-field">
                    <span class="nx-label">${escapeHtml(label)}</span>
                    <input
                        class="builder-color-input"
                        type="color"
                        data-builder-property="${escapeHtml(name)}"
                        value="${escapeHtml(colorValue)}"
                        aria-label="${escapeHtml(label)}"
                        title="${escapeHtml(colorValue)}"
                    >
                    <span class="builder-color-value" data-builder-color-value>${escapeHtml(colorValue)}</span>
                </label>`;
        };

        const syncColorFieldValue = (target, value) => {
            if (!(target instanceof HTMLElement)) {
                return;
            }

            const field = target.closest('.builder-color-field');
            if (!(field instanceof HTMLElement)) {
                return;
            }

            const colorValue = normalizeHexColor(value, '#000000');
            const valueLabel = field.querySelector('[data-builder-color-value]');
            if (valueLabel instanceof HTMLElement) {
                valueLabel.textContent = colorValue;
            }

            if (target instanceof HTMLInputElement) {
                target.title = colorValue;
                target.value = colorValue;
            }
        };

        const renderUploadField = (label, name, value, placeholder = 'https://...', options = {}) => `
            <label class="nx-field builder-properties-field builder-upload-field">
                <span class="nx-label">${escapeHtml(label)}</span>
                <div class="builder-upload-row">
                    <input
                        class="nx-input"
                        type="${escapeHtml(String(options?.input_type || 'url'))}"
                        data-builder-property="${escapeHtml(name)}"
                        value="${escapeHtml(value)}"
                        placeholder="${escapeHtml(placeholder)}">
                    <button class="builder-background-upload-trigger builder-choice-option" type="button" data-builder-action="background-upload" aria-label="${escapeHtml(String(options?.button_label || 'Enviar imagem'))}" title="${escapeHtml(String(options?.button_label || 'Enviar imagem'))}">
                        ${builderIcons.upload}
                    </button>
                    <input class="builder-background-upload-input" type="file" accept="${escapeHtml(String(options?.accept || 'image/*'))}" data-builder-upload-input hidden>
                </div>
            </label>`;

        const renderTextarea = (label, name, value, placeholder = '') => `
            <label class="nx-field builder-properties-field builder-properties-field--full">
                <span class="nx-label">${escapeHtml(label)}</span>
                <textarea class="nx-textarea" data-builder-property="${escapeHtml(name)}" placeholder="${escapeHtml(placeholder)}">${escapeHtml(value)}</textarea>
            </label>`;

        const sanitizeRichTextHtml = (value) => {
            const wrapper = document.createElement('div');
            wrapper.innerHTML = String(value ?? '');
            wrapper.querySelectorAll('script, style').forEach((node) => node.remove());
            wrapper.querySelectorAll('*').forEach((node) => {
                Array.from(node.attributes).forEach((attribute) => {
                    const attrName = String(attribute.name || '').toLowerCase();
                    const attrValue = String(attribute.value || '');

                    if (attrName.startsWith('on')) {
                        node.removeAttribute(attribute.name);
                        return;
                    }

                    if (node.tagName !== 'A' && ['href', 'target', 'rel'].includes(attrName)) {
                        node.removeAttribute(attribute.name);
                        return;
                    }

                    if (node.tagName === 'A' && attrName === 'href' && /^javascript:/i.test(attrValue)) {
                        node.removeAttribute(attribute.name);
                    }
                });
            });

            return wrapper.innerHTML;
        };

        const normalizeRichTextHtml = (value) => {
            const html = String(value ?? '').trim();
            if (html === '') {
                return '';
            }

            if (/<[a-z][\s\S]*>/i.test(html)) {
                return sanitizeRichTextHtml(html);
            }

            return escapeHtml(html).replace(/\n/g, '<br>');
        };

        const renderWysiwygField = (control, normalized) => {
            const label = String(control?.label || '');
            const name = String(control?.key || '');
            const value = Object.prototype.hasOwnProperty.call(normalized, name) ? normalized[name] : (control?.value ?? '');
            const placeholder = String(control?.placeholder || '');
            const tagKey = String(control?.tag_key || 'tag');
            const tagOptions = Array.isArray(control?.tag_options) ? control.tag_options : [];
            const tagValue = String(Object.prototype.hasOwnProperty.call(normalized, tagKey) ? normalized[tagKey] : 'p');
            const contentHtml = normalizeRichTextHtml(value);

            return `
                <div class="nx-field builder-properties-field builder-properties-field--full builder-wysiwyg-field">
                    <span class="nx-label">${escapeHtml(label)}</span>
                    <div class="builder-wysiwyg-shell">
                        <div class="builder-wysiwyg-toolbar" role="toolbar" aria-label="${escapeHtml(label)}">
                            <select class="nx-select builder-wysiwyg-tag" data-builder-property="${escapeHtml(tagKey)}" aria-label="Hierarquia">
                                ${tagOptions.map((option) => `<option value="${escapeHtml(option.value)}"${String(option.value) === tagValue ? ' selected' : ''}>${escapeHtml(option.label)}</option>`).join('')}
                            </select>
                            <div class="builder-wysiwyg-toolbar-buttons" aria-label="Formatacao">
                                <button class="builder-choice-option builder-wysiwyg-command" type="button" data-builder-richtext-command="bold" aria-label="Negrito" title="Negrito">${builderIcons.bold || builderIcons.text}</button>
                                <button class="builder-choice-option builder-wysiwyg-command" type="button" data-builder-richtext-command="italic" aria-label="Italico" title="Italico">${builderIcons.italic || builderIcons.text}</button>
                                <button class="builder-choice-option builder-wysiwyg-command" type="button" data-builder-richtext-command="underline" aria-label="Sublinhado" title="Sublinhado">${builderIcons.underline || builderIcons.text}</button>
                                <button class="builder-choice-option builder-wysiwyg-command" type="button" data-builder-richtext-command="link" aria-label="Link" title="Link">${builderIcons.link || builderIcons.externalLink || builderIcons['external-link'] || builderIcons.text}</button>
                            </div>
                        </div>
                        <div
                            class="builder-wysiwyg"
                            contenteditable="true"
                            spellcheck="false"
                            role="textbox"
                            aria-multiline="true"
                            data-builder-property="${escapeHtml(name)}"
                            data-builder-field-role="wysiwyg"
                            data-placeholder="${escapeHtml(placeholder)}"
                        >${contentHtml}</div>
                    </div>
                </div>`;
        };

        const renderSelect = (label, name, value, options = []) => `
            <label class="nx-field builder-properties-field">
                <span class="nx-label">${escapeHtml(label)}</span>
                <select class="nx-select" data-builder-property="${escapeHtml(name)}">
                    ${options.map((option) => `<option value="${escapeHtml(option.value)}"${String(option.value) === String(value) ? ' selected' : ''}>${escapeHtml(option.label)}</option>`).join('')}
                </select>
            </label>`;

        const renderIconChoiceField = (label, name, value, options = []) => `
            <div class="nx-field builder-properties-field builder-choice-field">
                <span class="nx-label builder-choice-label">${escapeHtml(label)}</span>
                <div class="builder-choice-options" role="radiogroup" aria-label="${escapeHtml(label)}">
                    ${options.map((option) => {
            const active = String(option.value) === String(value);
            const iconMarkup = builderIcons[String(option.icon || '').trim()] || option.icon || escapeHtml(option.label);
            return `
                            <button
                                class="builder-choice-option${active ? ' is-active' : ''}"
                                type="button"
                                draggable="false"
                                data-builder-property="${escapeHtml(name)}"
                                data-builder-value="${escapeHtml(option.value)}"
                                value="${escapeHtml(option.value)}"
                                aria-pressed="${active ? 'true' : 'false'}"
                                aria-label="${escapeHtml(option.label)}"
                                title="${escapeHtml(option.label)}"
                            >${iconMarkup}</button>`;
        }).join('')}
                </div>
            </div>`;

        const renderGroupControl = (control, normalized) => {
            const sections = Array.isArray(control?.sections) ? control.sections : [];
            const open = Boolean(control?.open);
            const body = sections.map((section, index) => {
                if (!matchesControlWhen(section, normalized)) {
                    return '';
                }

                const sectionControls = renderControlGroup(Array.isArray(section?.controls) ? section.controls : [], normalized);
                if (sectionControls === '') {
                    return '';
                }

                const sectionLabel = String(section?.label || '').trim();
                const sectionClass = sectionLabel !== '' ? 'builder-group-section' : 'builder-group-section builder-group-section--plain';

                return `
                    <div class="${sectionClass}" data-builder-group-section="${escapeHtml(String(index))}">
                        ${sectionLabel !== '' ? `<strong class="builder-group-section-title">${escapeHtml(sectionLabel)}</strong>` : ''}
                        <div class="builder-group-section-controls">
                            ${sectionControls}
                        </div>
                    </div>`;
            }).filter(Boolean).join('');

            return renderCollapse(String(control?.label || 'Grupo'), String(control?.key || control?.label || 'group'), body, open);
        };

        const getUnitRangeMax = (unit, fallbackMax = 1920) => {
            const normalizedUnit = String(unit || '').trim();
            if (normalizedUnit === '%' || normalizedUnit === 'vw') {
                return 100;
            }

            return Math.max(1, Number.parseInt(fallbackMax, 10) || 1920);
        };

        const renderUnitField = (control, normalized) => {
            const label = String(control?.label || '');
            const valueKey = String(control?.key || '');
            const unitKey = String(control?.unit_key || `${valueKey}_unit`);
            const unitOptions = Array.isArray(control?.options) ? control.options : [];
            const unitValue = Object.prototype.hasOwnProperty.call(normalized, unitKey) ? String(normalized[unitKey]) : String(control?.unit ?? '%');
            const min = Number.parseFloat(control?.min ?? 0);
            const max = getUnitRangeMax(unitValue, control?.max ?? 1920);
            const step = Math.max(Number.parseFloat(control?.step ?? 1) || 1, 0.0001);
            const currentValue = Number.parseFloat(normalized?.[valueKey]);
            const defaultValue = Number.parseFloat(control?.value);
            const normalizedValue = Number.isFinite(currentValue) ? currentValue : (Number.isFinite(defaultValue) ? defaultValue : 0);
            const value = Math.max(min, Math.min(max, normalizedValue));
            const rangeLabel = `${label}`;

            return `
                <div class="nx-field builder-properties-field builder-unit-field">
                    <div class="builder-unit-head">
                        <span class="nx-label builder-choice-label">${escapeHtml(rangeLabel)}</span>
                        <select class="nx-select builder-unit-select" data-builder-property="${escapeHtml(unitKey)}" data-builder-field-role="unit-select" aria-label="${escapeHtml(label)}">
                            ${unitOptions.map((option) => `<option value="${escapeHtml(option.value)}"${String(option.value) === String(unitValue) ? ' selected' : ''}>${escapeHtml(option.label)}</option>`).join('')}
                        </select>
                    </div>
                    <div class="builder-unit-stack">
                        <input
                            class="builder-unit-range"
                            type="range"
                            min="${escapeHtml(min)}"
                            max="${escapeHtml(max)}"
                            step="${escapeHtml(step)}"
                            draggable="false"
                            data-builder-property="${escapeHtml(valueKey)}"
                            data-builder-field-role="unit-range"
                            value="${escapeHtml(value)}"
                            aria-label="${escapeHtml(label)}"
                        >
                        <input
                            class="nx-input builder-unit-input"
                            type="number"
                            min="${escapeHtml(min)}"
                            max="${escapeHtml(max)}"
                            step="${escapeHtml(step)}"
                            inputmode="numeric"
                            data-builder-property="${escapeHtml(valueKey)}"
                            data-builder-field-role="unit-number"
                            value="${escapeHtml(value)}"
                            aria-label="${escapeHtml(label)}"
                        >
                    </div>
                </div>`;
        };

        const renderSpacingField = (control, normalized) => {
            const label = String(control?.label || '');
            const prefix = String(control?.prefix || '');
            const unitKey = String(control?.unit_key || `${prefix}_unit`);
            const unitOptions = Array.isArray(control?.options) && control.options.length > 0 ? control.options : [
                { value: 'px', label: 'px', icon: 'unitPx' },
                { value: '%', label: '%', icon: 'unitPercent' },
                { value: 'em', label: 'em', icon: 'unitEm' },
                { value: 'rem', label: 'rem', icon: 'unitRem' },
                { value: 'vw', label: 'vw', icon: 'unitVw' },
            ];
            const unitValue = String(normalized?.[unitKey] || control?.unit || 'px');
            const min = Number.parseFloat(control?.min ?? 0);
            const max = ['%', 'vw'].includes(unitValue) ? 100 : Math.max(0, Number.parseInt(control?.max ?? 1920, 10) || 1920);
            const step = Math.max(Number.parseFloat(control?.step ?? 1) || 1, 0.0001);
            const sides = [
                ['top', 'Superior'],
                ['right', 'Direita'],
                ['bottom', 'Inferior'],
                ['left', 'Esquerda'],
            ];

            return `
                <div class="builder-spacing-field" data-builder-spacing-prefix="${escapeHtml(prefix)}">
                    <div class="builder-spacing-unit-options builder-choice-options" role="radiogroup" aria-label="${escapeHtml(label)}">
                        ${unitOptions.map((option) => {
                const active = String(option.value) === String(unitValue);
                const iconMarkup = builderIcons[String(option.icon || '').trim()] || option.icon || escapeHtml(option.label);
                return `
                            <button
                                class="builder-choice-option${active ? ' is-active' : ''}"
                                type="button"
                                draggable="false"
                                data-builder-property="${escapeHtml(unitKey)}"
                                data-builder-value="${escapeHtml(option.value)}"
                                value="${escapeHtml(option.value)}"
                                aria-pressed="${active ? 'true' : 'false'}"
                                aria-label="${escapeHtml(option.label)}"
                                title="${escapeHtml(option.label)}"
                            >${iconMarkup}</button>`;
            }).join('')}
                    </div>
                    <div class="builder-spacing-grid" role="group" aria-label="${escapeHtml(label)}">
                        ${sides.map(([side, caption]) => {
                const key = `${prefix}_${side}`;
                const currentValue = Number.parseInt(normalized?.[key], 10);
                const value = Number.isFinite(currentValue) ? Math.max(0, currentValue) : 0;

                return `
                            <label class="builder-spacing-cell">
                                <input
                                    class="nx-input builder-spacing-input"
                                    type="number"
                                    min="${escapeHtml(min)}"
                                    max="${escapeHtml(max)}"
                                    step="${escapeHtml(step)}"
                                    inputmode="numeric"
                                    draggable="false"
                                    data-builder-property="${escapeHtml(key)}"
                                    data-builder-field-role="spacing-number"
                                    value="${escapeHtml(value)}"
                                    aria-label="${escapeHtml(label)} ${escapeHtml(caption)}"
                                >
                                <span class="builder-spacing-caption">${escapeHtml(caption)}</span>
                            </label>`;
            }).join('')}
                    </div>
                </div>`;
        };

        const syncUnitFieldPeers = (target, value) => {
            if (!(target instanceof HTMLElement)) {
                return;
            }

            const field = target.closest('.builder-unit-field');
            if (!(field instanceof HTMLElement)) {
                return;
            }

            const nextValue = String(value ?? '');
            field.querySelectorAll('[data-builder-field-role="unit-range"], [data-builder-field-role="unit-number"]').forEach((node) => {
                if (!(node instanceof HTMLInputElement) || node === target) {
                    return;
                }

                node.value = nextValue;
            });
        };

        const getTypographyDefaults = (normalized) => {
            const type = String(normalized?.type || 'text');
            const tag = normalizeTextTag(normalized?.tag || (type === 'button' ? 'p' : 'p'), 'p');
            const isHeading = /^h[1-6]$/.test(tag);
            const isButton = type === 'button';

            if (isHeading) {
                const headingDefaults = {
                    h1: { font_size: 72, line_height: 1.05, letter_spacing: -0.04, font_weight: '800' },
                    h2: { font_size: 56, line_height: 1.08, letter_spacing: -0.03, font_weight: '800' },
                    h3: { font_size: 40, line_height: 1.12, letter_spacing: -0.02, font_weight: '700' },
                    h4: { font_size: 30, line_height: 1.2, letter_spacing: -0.015, font_weight: '700' },
                    h5: { font_size: 18, line_height: 1.25, letter_spacing: -0.01, font_weight: '700' },
                    h6: { font_size: 16, line_height: 1.3, letter_spacing: 0, font_weight: '700' },
                }[tag];

                return {
                    font_family: String(normalized?.font_family || "var(--font-sans, 'Google Sans Flex', Arial, sans-serif)"),
                    font_size: Number.isFinite(Number.parseFloat(normalized?.font_size)) ? Number.parseFloat(normalized.font_size) : headingDefaults.font_size,
                    font_size_unit: String(normalized?.font_size_unit || 'px'),
                    font_weight: String(normalized?.font_weight || headingDefaults.font_weight),
                    text_transform: String(normalized?.text_transform || 'none'),
                    font_style: String(normalized?.font_style || 'normal'),
                    text_decoration: String(normalized?.text_decoration || 'none'),
                    line_height: Number.isFinite(Number.parseFloat(normalized?.line_height)) ? Number.parseFloat(normalized.line_height) : headingDefaults.line_height,
                    line_height_unit: String(normalized?.line_height_unit || ''),
                    letter_spacing: Number.isFinite(Number.parseFloat(normalized?.letter_spacing)) ? Number.parseFloat(normalized.letter_spacing) : headingDefaults.letter_spacing,
                    letter_spacing_unit: String(normalized?.letter_spacing_unit || 'em'),
                    word_spacing: Number.isFinite(Number.parseFloat(normalized?.word_spacing)) ? Number.parseFloat(normalized.word_spacing) : 0,
                    word_spacing_unit: String(normalized?.word_spacing_unit || 'px'),
                    text_align: String(normalized?.text_align || 'left'),
                };
            }

            return {
                font_family: String(normalized?.font_family || "var(--font-sans, 'Google Sans Flex', Arial, sans-serif)"),
                font_size: Number.isFinite(Number.parseFloat(normalized?.font_size)) ? Number.parseFloat(normalized.font_size) : (isButton ? 16 : 16),
                font_size_unit: String(normalized?.font_size_unit || 'px'),
                font_weight: String(normalized?.font_weight || (isButton ? '700' : '400')),
                text_transform: String(normalized?.text_transform || 'none'),
                font_style: String(normalized?.font_style || 'normal'),
                text_decoration: String(normalized?.text_decoration || 'none'),
                line_height: Number.isFinite(Number.parseFloat(normalized?.line_height)) ? Number.parseFloat(normalized.line_height) : (isButton ? 1.1 : 1.65),
                line_height_unit: String(normalized?.line_height_unit || ''),
                letter_spacing: Number.isFinite(Number.parseFloat(normalized?.letter_spacing)) ? Number.parseFloat(normalized.letter_spacing) : 0,
                letter_spacing_unit: String(normalized?.letter_spacing_unit || 'em'),
                word_spacing: Number.isFinite(Number.parseFloat(normalized?.word_spacing)) ? Number.parseFloat(normalized.word_spacing) : 0,
                word_spacing_unit: String(normalized?.word_spacing_unit || 'px'),
                text_align: String(normalized?.text_align || 'left'),
            };
        };

        const matchesControlWhen = (control, normalized) => {
            const when = control?.when;
            if (!when || typeof when !== 'object') {
                return true;
            }

            return Object.entries(when).every(([field, expected]) => {
                const current = String(normalized?.[field] ?? '');
                if (Array.isArray(expected)) {
                    return expected.map((item) => String(item)).includes(current);
                }

                return current === String(expected);
            });
        };

        const renderCollapse = (title, name, body, open = true) => `
            <details class="editor-accordion" data-builder-properties-group="${escapeHtml(name)}"${open ? ' open' : ''}>
                <summary class="editor-accordion-summary" title="${escapeHtml(title)}">
                    <span class="editor-accordion-title">${escapeHtml(title)}</span>
                    <span class="editor-accordion-toggle">${builderIcons.chevronDown}</span>
                </summary>
                <div class="editor-accordion-body">
                    ${body}
                    <div class="builder-properties-group-extend" data-builder-properties-extend="${escapeHtml(name)}"></div>
                </div>
            </details>`;

        const renderControl = (control, normalized) => {
            const type = String(control?.type || 'field');
            const label = String(control?.label || '');
            const key = String(control?.key || '');
            const value = Object.prototype.hasOwnProperty.call(normalized, key) ? normalized[key] : (control?.value ?? '');

            if (type === 'group') {
                return renderGroupControl(control, normalized);
            }

            if (type === 'spacing') {
                return renderSpacingField(control, normalized);
            }

            if (!key) {
                return '';
            }

            if (!matchesControlWhen(control, normalized)) {
                return '';
            }

            if (type === 'select') {
                return renderSelect(label, key, value, Array.isArray(control?.options) ? control.options : []);
            }

            if (type === 'textarea') {
                return renderTextarea(label, key, value, String(control?.placeholder || ''));
            }

            if (type === 'wysiwyg') {
                return renderWysiwygField(control, normalized);
            }

            if (type === 'number') {
                return renderField(label, key, value, String(control?.placeholder || ''), {
                    type: 'number',
                    min: control?.min,
                    max: control?.max,
                    step: control?.step,
                    inputmode: control?.inputmode || 'numeric',
                });
            }

            if (type === 'color') {
                return renderColorField(label, key, value, String(control?.fallback || '#000000'));
            }

            if (type === 'upload-field') {
                return renderUploadField(label, key, value, String(control?.placeholder || 'https://...'), control);
            }

            if (type === 'icon-choice') {
                return renderIconChoiceField(label, key, value, Array.isArray(control?.options) ? control.options : []);
            }

            if (type === 'unit-field') {
                return renderUnitField(control, normalized);
            }

            let placeholder = String(control?.placeholder || '');
            const placeholderWhen = String(control?.placeholder_when || '').trim();
            if (placeholderWhen && String(normalized.tag || normalized.display || '') === placeholderWhen) {
                placeholder = String(control?.placeholder_for || placeholder || '');
            }

            return renderField(label, key, value, placeholder);
        };

        const renderControlGroup = (controls, normalized) => {
            if (!Array.isArray(controls) || controls.length === 0) {
                return '';
            }

            return controls.map((control) => renderControl(control, normalized)).filter(Boolean).join('');
        };

        builderRoots.forEach((root) => {
            const form = root.closest('form');
            const source = root.querySelector('[data-builder-source]') || (form ? form.querySelector('[data-builder-source]') : null);
            const canvas = root.querySelector('[data-builder-block-list]');
            const stage = root.querySelector('.builder-canvas-stage');
            const dragSurface = stage || canvas;
            const properties = document.querySelector('[data-builder-properties]');
            const count = root.querySelector('[data-builder-count]');
            const propertiesCount = document.querySelector('[data-builder-properties-count]');
            const empty = root.querySelector('[data-builder-empty]');
            const addButtons = Array.from(document.querySelectorAll('[data-builder-add]'));
            const sidebarShell = root.querySelector('[data-builder-sidebar-modal]');
            const sidebarOverlay = root.querySelector('[data-builder-sidebar-overlay]');
            const sidebarClose = root.querySelector('[data-builder-sidebar-close]');
            const sidebarOpen = root.querySelector('[data-builder-sidebar-open]');
            const resetButton = root.querySelector('[data-builder-reset]');
            const jsonTrigger = root.querySelector('[data-builder-json-trigger]');
            const jsonShell = root.querySelector('[data-builder-json-modal]');
            const jsonOverlay = root.querySelector('[data-builder-json-overlay]');
            const jsonClose = root.querySelector('[data-builder-json-close]');
            const generatedStyles = root.querySelector('[data-builder-generated-styles]');
            const sidebarTabs = Array.from(document.querySelectorAll('[data-editor-sidebar-tab]'));
            const sidebarTabTargets = Array.from(document.querySelectorAll('[data-editor-sidebar-tab-target]'));
            const sidebarPanels = Array.from(document.querySelectorAll('[data-editor-sidebar-panel]'));
            const structurePanel = document.querySelector('[data-builder-structure]');

            if (!source || !canvas) {
                return;
            }

            let state = normalizeDocument(source.value);
            let selectedPath = state.blocks.length > 0 ? [0] : [];
            let dragState = null;
            const shellTimers = new WeakMap();

            const closeShell = (shell) => {
                if (!(shell instanceof HTMLElement)) {
                    return;
                }

                const previousTimer = shellTimers.get(shell);
                if (previousTimer) {
                    window.clearTimeout(previousTimer);
                }

                shell.classList.remove('is-open');
                shell.setAttribute('aria-hidden', 'true');
                const timer = window.setTimeout(() => {
                    shell.hidden = true;
                }, 180);
                shellTimers.set(shell, timer);
            };

            const openShell = (shell, focusTarget = null) => {
                if (!(shell instanceof HTMLElement)) {
                    return;
                }

                const previousTimer = shellTimers.get(shell);
                if (previousTimer) {
                    window.clearTimeout(previousTimer);
                }

                shell.hidden = false;
                shell.setAttribute('aria-hidden', 'false');
                window.requestAnimationFrame(() => {
                    shell.classList.add('is-open');
                    const target = focusTarget && focusTarget instanceof HTMLElement ? focusTarget : shell.querySelector('textarea, button, [href], input, select');
                    if (target && typeof target.focus === 'function') {
                        target.focus({ preventScroll: true });
                    }
                });
            };

            const openSidebarShell = () => {
                if (!(sidebarShell instanceof HTMLElement)) {
                    return;
                }

                openShell(sidebarShell, sidebarShell.querySelector('[data-builder-add]'));
            };

            const closeSidebarShell = () => {
                if (sidebarShell instanceof HTMLElement) {
                    closeShell(sidebarShell);
                }
            };

            const countBlocks = (blocks) => blocks.reduce((total, block) => {
                const normalized = normalizeBlock(block);
                return total + 1 + countBlocks(Array.isArray(normalized.children) ? normalized.children : []);
            }, 0);

            const sync = () => {
                source.value = JSON.stringify(state, null, 2);
                if (count) {
                    count.textContent = `${countBlocks(state.blocks)} itens`;
                }
                if (propertiesCount) {
                    propertiesCount.textContent = `${countBlocks(state.blocks)} itens`;
                }
                if (empty) {
                    empty.classList.toggle('is-hidden', state.blocks.length > 0);
                }
            };

            const applySelectedCanvasState = () => {
                canvas.querySelectorAll('[data-builder-block]').forEach((node) => {
                    if (!(node instanceof HTMLElement)) {
                        return;
                    }

                    const path = normalizePath(node.getAttribute('data-builder-path') || '');
                    const resolved = resolvePath(path);
                    const selected = isSamePath(path, selectedPath);
                    const selectedBranch = Boolean(resolved && isContainerBlock(resolved.block) && selectedPath.length > path.length && isPathPrefix(path, selectedPath));
                    node.classList.toggle('is-selected', selected || selectedBranch);
                });
            };

            setSidebarTab = (tab) => {
                const nextTab = ['items', 'item', 'structure', 'document'].includes(tab) ? tab : 'document';

                sidebarTabs.forEach((button) => {
                    const active = button.getAttribute('data-editor-sidebar-tab') === nextTab;
                    button.classList.toggle('is-active', active);
                    button.setAttribute('aria-selected', active ? 'true' : 'false');
                    button.tabIndex = active ? 0 : -1;
                });

                sidebarTabTargets.forEach((button) => {
                    const active = nextTab === 'items';
                    button.classList.toggle('is-active', active);
                    button.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                sidebarPanels.forEach((panel) => {
                    const active = panel.getAttribute('data-editor-sidebar-panel') === nextTab;
                    panel.classList.toggle('is-active', active);
                    panel.hidden = !active;
                });
            };

            const renderStructureNode = (block, path = []) => {
                const normalized = normalizeBlock(block);
                const children = Array.isArray(normalized.children) ? normalized.children : [];
                const label = getBlockDisplayTitle(normalized, builderTypes[normalized.type]?.label || normalized.type);
                const isSelected = isSamePath(path, selectedPath);
                const childrenHtml = children.length > 0
                    ? `<div class="editor-structure-children">${children.map((child, index) => renderStructureNode(child, path.concat(index))).join('')}</div>`
                    : '';

                return `
                    <div class="editor-structure-branch">
                        <button class="editor-structure-item${isSelected ? ' is-active' : ''}" type="button" data-builder-structure-path="${escapeHtml(pathToString(path))}" aria-label="${escapeHtml(label)}" title="${escapeHtml(label)}">
                            <span class="editor-structure-item-copy">
                                <strong class="editor-structure-item-type">${escapeHtml(builderTypes[normalized.type]?.label || normalized.type)}</strong>
                                <span class="editor-structure-item-label">${escapeHtml(label)}</span>
                            </span>
                            <span class="editor-structure-item-meta">
                                <span class="editor-structure-item-count">${children.length}</span>
                                ${builderIcons.chevronDown}
                            </span>
                        </button>
                        ${childrenHtml}
                    </div>`;
            };

            const renderStructure = () => {
                if (!(structurePanel instanceof HTMLElement)) {
                    return;
                }

                structurePanel.innerHTML = state.blocks.length > 0
                    ? `<div class="editor-structure-list">${state.blocks.map((block, index) => renderStructureNode(block, [index])).join('')}</div>`
                    : '<div class="editor-structure-empty">Nenhum item no documento ainda.</div>';
            };

            const pathToString = (path) => normalizePath(path).join('.');

            const resolvePath = (path) => {
                const parts = normalizePath(path);
                if (parts.length === 0) {
                    return null;
                }

                let list = state.blocks;
                let block = null;
                for (let depth = 0; depth < parts.length; depth += 1) {
                    const index = parts[depth];
                    if (!Array.isArray(list) || index < 0 || index >= list.length) {
                        return null;
                    }

                    block = list[index];
                    if (depth < parts.length - 1) {
                        if (!block || !Array.isArray(block.children)) {
                            return null;
                        }

                        list = block.children;
                    }
                }

                return {
                    path: parts,
                    list,
                    index: parts[parts.length - 1],
                    block,
                };
            };

            const clampSelectedPath = () => {
                if (state.blocks.length === 0) {
                    selectedPath = [];
                    return;
                }

                if (!resolvePath(selectedPath)) {
                    selectedPath = [0];
                }
            };

            const getSelectedResolved = () => {
                clampSelectedPath();
                return resolvePath(selectedPath);
            };

            const getSelectedBlock = () => {
                const resolved = getSelectedResolved();
                return resolved ? resolved.block : null;
            };

            const getTargetListForInsertion = () => {
                const selected = getSelectedResolved();
                if (!selected) {
                    return state.blocks;
                }

                const block = selected.block;
                if (!isContainerBlock(block)) {
                    return state.blocks;
                }

                if (!Array.isArray(block.children)) {
                    block.children = [];
                }

                return block.children;
            };

            const renderCanvasNodes = (blocks, parentPath = []) => {
                if (!Array.isArray(blocks) || blocks.length === 0) {
                    return '';
                }

                return blocks.map((block, index) => {
                    const normalized = normalizeBlock(block);
                    const path = parentPath.concat(index);
                    const selected = isSamePath(path, selectedPath);
                    const selectedBranch = isContainerBlock(normalized) && selectedPath.length > path.length && isPathPrefix(path, selectedPath);
                    const selectedState = selected || selectedBranch;
                    const dragging = Boolean(dragState && dragState.sourceType === 'block' && isSamePath(path, dragState.sourcePath));
                    const drop = Boolean(dragState && dragState.targetPath && isSamePath(path, dragState.targetPath));
                    const isContainer = isContainerBlock(normalized);
                    const children = Array.isArray(normalized.children) && normalized.children.length > 0
                        ? renderCanvasNodes(normalized.children, path)
                        : '';
                    const preview = normalized.type === 'container'
                        ? renderPreviewBlock(normalized, children, path, { editor: true })
                        : renderPreviewBlock(normalized, '', path, { editor: true });

                    return `
                        <div class="builder-canvas-item-shell${selectedState ? ' is-selected' : ''}${dragging ? ' is-dragging' : ''}${drop ? ` is-drop-${escapeHtml(dragState.position || 'before')}` : ''}" data-builder-block data-builder-path="${pathToString(path)}" data-builder-type="${escapeHtml(normalized.type)}" draggable="true">
                            ${isContainer ? `
                                <div class="builder-canvas-item-handle" aria-label="Ações do item">
                                    <button class="builder-canvas-item-handle-button" type="button" draggable="false" data-builder-action="move-up" aria-label="Mover para cima" title="Mover para cima"><span class="nx nx-chevron-up"></span></button>
                                    <button class="builder-canvas-item-handle-button" type="button" draggable="false" data-builder-action="move-down" aria-label="Mover para baixo" title="Mover para baixo"><span class="nx nx-chevron-down"></span></button>
                                    <button class="builder-canvas-item-handle-button" type="button" draggable="false" data-builder-action="edit" aria-label="Editar item" title="Editar item"><span class="nx nx-edit"></span></button>
                                    <button class="builder-canvas-item-handle-button" type="button" draggable="false" data-builder-action="remove" aria-label="Excluir item" title="Excluir item"><span class="nx nx-close"></span></button>
                                </div>
                            ` : `
                                <div class="builder-canvas-item-handle builder-canvas-item-handle--compact" aria-label="Ações do item">
                                    <button class="builder-canvas-item-handle-button builder-canvas-item-handle-button--compact" type="button" draggable="false" data-builder-action="edit" aria-label="Editar item" title="Editar item"><span class="nx nx-edit"></span></button>
                                </div>
                            `}
                            <div class="builder-canvas-item-body">
                                ${preview}
                            </div>
                        </div>`;
                }).join('');
            };

            const isPathPrefix = (prefix, path) => {
                const left = normalizePath(prefix);
                const right = normalizePath(path);

                if (left.length === 0 || left.length > right.length) {
                    return false;
                }

                return left.every((part, index) => part === right[index]);
            };

            const getDropTargetFromEvent = (event) => {
                const block = event.target instanceof Element ? event.target.closest('[data-builder-block]') : null;

                if (!block) {
                    return {
                        targetPath: null,
                        position: 'root',
                    };
                }

                const path = normalizePath(block.getAttribute('data-builder-path') || '');
                const resolved = resolvePath(path);
                if (!resolved) {
                    return null;
                }

                const rect = block.getBoundingClientRect();
                const offsetY = event.clientY - rect.top;
                const upper = rect.height * 0.25;
                const lower = rect.height * 0.75;

                let position = 'before';
                if (resolved.block && isContainerBlock(resolved.block) && offsetY >= upper && offsetY <= lower) {
                    position = 'inside';
                } else if (offsetY > rect.height / 2) {
                    position = 'after';
                }

                return {
                    targetPath: resolved.path,
                    position,
                };
            };

            const sameDragState = (next) => {
                if (!dragState && !next) {
                    return true;
                }

                if (!dragState || !next) {
                    return false;
                }

                return dragState.sourceType === next.sourceType
                    && dragState.type === next.type
                    && pathToString(dragState.sourcePath || []) === pathToString(next.sourcePath || [])
                    && pathToString(dragState.targetPath || []) === pathToString(next.targetPath || [])
                    && String(dragState.position || '') === String(next.position || '');
            };

            const setDragState = (nextState) => {
                if (sameDragState(nextState)) {
                    return;
                }

                dragState = nextState;
                renderCanvas();

                if (stage) {
                    stage.classList.toggle('is-drop-root', Boolean(dragState && dragState.position === 'root'));
                }
            };

            const clearDragState = () => {
                if (!dragState) {
                    return;
                }

                dragState = null;
                renderCanvas();

                if (stage) {
                    stage.classList.remove('is-drop-root');
                }
            };

            const renderCanvas = () => {
                canvas.innerHTML = renderCanvasNodes(state.blocks);
            };

            const renderGeneratedStyles = () => {
                if (!(generatedStyles instanceof HTMLStyleElement || generatedStyles instanceof HTMLUnknownElement || generatedStyles instanceof HTMLElement)) {
                    return;
                }

                const css = renderBuilderStylesFromBlocks(state.blocks);
                generatedStyles.textContent = css;
            };

            const renderProperties = () => {
                if (!properties) {
                    return;
                }

                const accordionSnapshot = new Map();
                properties.querySelectorAll('details.editor-accordion[data-builder-properties-group]').forEach((node) => {
                    if (!(node instanceof HTMLDetailsElement)) {
                        return;
                    }

                    const group = node.getAttribute('data-builder-properties-group') || '';
                    if (!group) {
                        return;
                    }

                    accordionSnapshot.set(group, node.open);
                });

                const activeElement = document.activeElement;
                const activeSnapshot = activeElement instanceof HTMLElement && properties.contains(activeElement)
                    ? {
                        property: activeElement.getAttribute('data-builder-property') || '',
                        role: activeElement.getAttribute('data-builder-field-role') || '',
                        value: activeElement.value,
                        start: typeof activeElement.selectionStart === 'number' ? activeElement.selectionStart : null,
                        end: typeof activeElement.selectionEnd === 'number' ? activeElement.selectionEnd : null,
                        scrollTop: activeElement.scrollTop,
                    }
                    : null;

                const resolved = getSelectedResolved();
                const selected = resolved ? resolved.block : null;

                if (!selected) {
                    properties.innerHTML = '<div class="builder-properties-empty">Selecione um item no canvas para editar.</div>';
                    return;
                }

                const normalized = normalizeBlock(selected);
                const typeLabel = builderTypes[normalized.type]?.label || normalized.type;
                const itemTitle = getBlockDisplayTitle(normalized, typeLabel);
                const contentFields = [];
                const styleFields = [];
                const cssFields = [];
                let cssWidgetFields = '';
                if (normalized.type === 'container') {
                    const containerControls = builderTypes.container?.controls || {};
                    contentFields.push(renderControlGroup(containerControls.content || [], normalized));
                    styleFields.push(renderControlGroup(containerControls.style || [], normalized));
                    cssWidgetFields = renderControlGroup(containerControls.css || [], normalized);
                } else if (normalized.type === 'text') {
                    const textControls = builderTypes.text?.controls || {};
                    contentFields.push(renderControlGroup(textControls.content || [], normalized));
                    styleFields.push(renderControlGroup(textControls.style || [], normalized));
                    cssWidgetFields = renderControlGroup(textControls.css || [], normalized);
                } else if (normalized.type === 'image') {
                    contentFields.push(renderField('Imagem', 'src', normalized.src, 'https://...'));
                    contentFields.push(renderField('Texto alternativo', 'alt', normalized.alt, 'Descricao da imagem'));
                    contentFields.push(renderField('Legenda', 'caption', normalized.caption, 'Legenda opcional'));
                    styleFields.push(renderField('Altura', 'height', normalized.height, '675'));
                } else if (normalized.type === 'button') {
                    const buttonControls = builderTypes.button?.controls || {};
                    contentFields.push(renderField('Texto do botao', 'label', normalized.label, 'Saiba mais'));
                    contentFields.push(renderField('URL', 'url', normalized.url, '/contato'));
                    styleFields.push(renderControlGroup(buttonControls.style || [], normalized));
                } else if (normalized.type === 'spacer') {
                    contentFields.push(renderField('Altura', 'height', normalized.height, '32'));
                } else if (normalized.type === 'html') {
                    contentFields.push(renderTextarea('HTML', 'content', normalized.content, '<p>...</p>'));
                } else {
                    contentFields.push(renderTextarea('Conteudo', 'content', normalized.content, 'Texto do item'));
                }

                if (cssWidgetFields !== '') {
                    cssFields.push(cssWidgetFields);
                } else {
                    cssFields.push(renderField('Classe CSS', 'css_class', normalized.css_class ?? '', 'minha-classe'));
                    cssFields.push(renderTextarea('CSS', 'custom_css', normalized.custom_css ?? '', '.minha-classe { }'));
                }

                const contentCollapse = renderCollapse('Content', 'content', contentFields.join(''), true);
                const styleCollapse = renderCollapse('Style', 'style', styleFields.join(''), true);
                const cssCollapse = renderCollapse('CSS', 'css', cssFields.join(''), false);

                properties.innerHTML = `
                    <div class="builder-properties-summary">
                        <strong class="builder-properties-summary-title">${escapeHtml(itemTitle)}</strong>
                    </div>
                    <div class="builder-properties-card" data-builder-properties-card data-builder-selected-path="${pathToString(selectedPath)}">
                        ${contentCollapse}
                        ${styleCollapse}
                        ${cssCollapse}
                    </div>`;

                properties.querySelectorAll('details.editor-accordion[data-builder-properties-group]').forEach((node) => {
                    if (!(node instanceof HTMLDetailsElement)) {
                        return;
                    }

                    const group = node.getAttribute('data-builder-properties-group') || '';
                    if (!group || !accordionSnapshot.has(group)) {
                        return;
                    }

                    node.open = Boolean(accordionSnapshot.get(group));
                });

                if (properties) {
                    document.dispatchEvent(new CustomEvent('nexus:builder:properties-rendered', {
                        detail: {
                            block: normalized,
                            path: selectedPath.slice(),
                            root,
                            properties,
                        },
                    }));
                }

                if (activeSnapshot && activeSnapshot.property) {
                    window.requestAnimationFrame(() => {
                        const baseSelector = `[data-builder-property="${CSS.escape(activeSnapshot.property)}"]`;
                        const roleSelector = activeSnapshot.role ? `${baseSelector}[data-builder-field-role="${CSS.escape(activeSnapshot.role)}"]` : baseSelector;
                        const field = properties.querySelector(roleSelector) || properties.querySelector(baseSelector);
                        if (!(field instanceof HTMLElement)) {
                            return;
                        }

                        const isFocusable = field instanceof HTMLInputElement
                            || field instanceof HTMLTextAreaElement
                            || field instanceof HTMLSelectElement;
                        if (!isFocusable) {
                            return;
                        }

                        field.focus({ preventScroll: true });
                        if (field instanceof HTMLInputElement && field.type !== 'number' && typeof activeSnapshot.start === 'number' && typeof activeSnapshot.end === 'number' && 'setSelectionRange' in field) {
                            try {
                                field.setSelectionRange(activeSnapshot.start, activeSnapshot.end);
                            } catch (error) {
                                void error;
                            }
                        }

                        if ('scrollTop' in field && typeof activeSnapshot.scrollTop === 'number') {
                            field.scrollTop = activeSnapshot.scrollTop;
                        }
                    });
                }
            };

            const rerender = () => {
                clampSelectedPath();
                renderCanvas();
                renderGeneratedStyles();
                renderProperties();
                renderStructure();
                sync();
            };

            const setSelectedPath = (path) => {
                const resolved = resolvePath(path);
                selectedPath = resolved ? resolved.path : (state.blocks.length > 0 ? [0] : []);
                rerender();
                setSidebarTab('item');
            };

            const applyPropertyChange = (field, target) => {
                const resolved = getSelectedResolved();
                if (!resolved) {
                    return;
                }

                const current = Object.assign({}, resolved.block);
                const typographyDefaults = getTypographyDefaults(current);
                const typographyNumberFields = new Set(['font_size', 'line_height', 'letter_spacing', 'word_spacing']);
                const typographyUnitFields = new Set(['font_size_unit', 'line_height_unit', 'letter_spacing_unit', 'word_spacing_unit']);
                const typographyStyleFields = new Set(['font_family', 'font_weight', 'text_transform', 'font_style', 'text_decoration', 'text_align']);
                let value = '';

                if (target instanceof HTMLInputElement || target instanceof HTMLTextAreaElement || target instanceof HTMLSelectElement) {
                    value = target.value;
                } else if (target instanceof HTMLElement && target.isContentEditable) {
                    value = sanitizeRichTextHtml(target.innerHTML || target.innerText || target.textContent || '');
                } else {
                    value = String(target?.value ?? '');
                }

                if (field === 'height' || field === 'level' || field === 'gap') {
                    value = Number.parseInt(value, 10);
                    if (Number.isNaN(value)) {
                        value = field === 'level' ? 2 : 0;
                    }
                }

                if (typographyNumberFields.has(field)) {
                    const parsed = Number.parseFloat(value);
                    if (Number.isNaN(parsed)) {
                        value = typographyDefaults[field] ?? 0;
                    } else {
                        value = parsed;
                    }
                }

                if (field === 'tag') {
                    if (current.type === 'container') {
                        value = value === 'section' ? 'section' : 'div';
                        if (value === 'section') {
                            if (current.width_unit === undefined || current.width_unit === null || String(current.width_unit).trim() === '') {
                                current.width_unit = '%';
                            }
                            if (current.width_value === undefined || current.width_value === null || String(current.width_value).trim() === '') {
                                current.width_value = 100;
                            }
                        }
                    } else if (current.type === 'text') {
                        value = normalizeTextTag(value, current.tag || 'p');
                    }
                }

                if (field === 'width_value') {
                    value = Number.parseInt(value, 10);
                    if (Number.isNaN(value)) {
                        value = 0;
                    }
                    value = Math.max(0, Math.min(1920, value));
                }

            if (field === 'width_unit') {
                value = ['%', 'px', 'em', 'rem', 'vw'].includes(String(value)) ? String(value) : '%';
            }

                if (String(field).startsWith('padding_unit') || String(field).startsWith('margin_unit')) {
                    value = ['px', '%', 'em', 'rem', 'vw'].includes(String(value)) ? String(value) : 'px';
                }

                if ((String(field).startsWith('padding_') || String(field).startsWith('margin_'))
                    && !String(field).endsWith('_unit')) {
                    value = Number.parseInt(value, 10);
                    if (Number.isNaN(value)) {
                        value = 0;
                    }
                    value = Math.max(0, Math.min(1920, value));
                }

                if (typographyUnitFields.has(field)) {
                    value = String(value).trim() !== '' ? String(value) : String(typographyDefaults[field] ?? '');
                }

                if (typographyStyleFields.has(field)) {
                    value = String(value).trim() !== '' ? String(value) : String(typographyDefaults[field] ?? '');
                }

                if (target instanceof HTMLInputElement && target.type === 'color') {
                    value = normalizeHexColor(value, String(target.getAttribute('value') || '#000000'));
                }

                current[field] = value;
                if (field === 'background_mode') {
                    current.background_mode = ['solid', 'gradient', 'image'].includes(String(value)) ? String(value) : 'solid';
                }
                if (field === 'display') {
                    current.layout = value;
                }
                if (String(field).startsWith('padding_')) {
                    current.padding = buildSpacingCssValue(Object.assign({}, current, { [field]: value }), 'padding');
                }
                if (String(field).startsWith('margin_')) {
                    current.margin = buildSpacingCssValue(Object.assign({}, current, { [field]: value }), 'margin');
                }
                const normalized = normalizeBlock(current);
                resolved.list[resolved.index] = normalized;

                if (field === 'content' && target instanceof HTMLElement && target.isContentEditable) {
                    renderCanvas();
                    renderGeneratedStyles();
                    sync();
                    return;
                }

                if (typographyNumberFields.has(field)
                    || typographyUnitFields.has(field)
                    || typographyStyleFields.has(field)
                    || field === 'width_value'
                    || field === 'width_unit'
                    || field === 'padding_unit'
                    || field === 'margin_unit'
                    || String(field).startsWith('padding_')
                    || String(field).startsWith('margin_')) {
                    renderGeneratedStyles();
                    sync();
                    return;
                }

                if (target instanceof HTMLInputElement && target.type === 'color') {
                    syncColorFieldValue(target, value);
                    renderGeneratedStyles();
                    sync();
                    return;
                }

                if (field.startsWith('background_')) {
                    rerender();
                    return;
                }

                rerender();
            };

            const uploadBackgroundImage = async (input) => {
                if (!(input instanceof HTMLInputElement) || !input.files || input.files.length === 0) {
                    return;
                }

                const file = input.files[0];
                if (!file) {
                    return;
                }

                const formData = new FormData();
                formData.append('action', 'builder_upload_background');
                formData.append('file', file);

                const response = await fetch(window.location.href, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                const payload = await response.json().catch(() => null);
                if (!response.ok || !payload || payload.ok !== true || !payload.url) {
                    throw new Error((payload && payload.message) ? payload.message : 'Nao foi possivel enviar a imagem.');
                }

                const resolved = getSelectedResolved();
                if (!resolved) {
                    return;
                }

                const current = Object.assign({}, resolved.block, {
                    background_mode: 'image',
                    background_image: String(payload.url || ''),
                });
                resolved.list[resolved.index] = normalizeBlock(current);
                rerender();
            };

            const insertBlock = (type) => {
                const selected = getSelectedResolved();
                const list = getTargetListForInsertion();
                const block = createBlock(type);
                const isRootList = list === state.blocks;

                if (isRootList && block.type !== 'container') {
                    const wrapper = wrapBlockInContainer(block);
                    list.push(wrapper);
                    selectedPath = [state.blocks.length - 1, 0];
                } else {
                    list.push(block);

                    if (selected && isContainerBlock(selected.block)) {
                        selectedPath = selected.path.concat(list.length - 1);
                    } else if (isRootList) {
                        selectedPath = [state.blocks.length - 1];
                    } else {
                        selectedPath = selected ? selected.path.concat(list.length - 1) : [state.blocks.length - 1];
                    }
                }

                rerender();
                setSidebarTab('item');
            };

            const insertBlockAt = (type, target = null) => {
                const block = createBlock(type);

                if (!target || target.position === 'root') {
                    return insertAtRoot(block);
                }

                const resolved = target.targetPath ? resolvePath(target.targetPath) : null;
                if (!resolved) {
                    return insertAtRoot(block);
                }

                if (target.position === 'inside' && resolved.block && isContainerBlock(resolved.block)) {
                    if (!Array.isArray(resolved.block.children)) {
                        resolved.block.children = [];
                    }

                    resolved.block.children.push(block);
                    return resolved.path.concat(resolved.block.children.length - 1);
                }

                const list = resolved.list;
                let index = resolved.index + (target.position === 'after' ? 1 : 0);
                index = Math.max(0, Math.min(list.length, index));

                if (list === state.blocks && block.type !== 'container') {
                    const wrapper = wrapBlockInContainer(block);
                    list.splice(index, 0, wrapper);
                    return [index, 0];
                }

                list.splice(index, 0, block);
                return resolved.path.slice(0, -1).concat(index);
            };

            const moveBlockToTarget = (sourcePath, target = null) => {
                const source = resolvePath(sourcePath);
                if (!source) {
                    return null;
                }

                if (target && target.targetPath && isPathPrefix(source.path, target.targetPath)) {
                    return source.path;
                }

                const [item] = source.list.splice(source.index, 1);
                let destinationList = state.blocks;
                let destinationIndex = destinationList.length;
                let wrappedRoot = false;

                if (target && target.position !== 'root' && target.targetPath) {
                    const resolved = resolvePath(target.targetPath);
                    if (!resolved) {
                        source.list.splice(source.index, 0, item);
                        return source.path;
                    }

                    if (target.position === 'inside' && resolved.block && isContainerBlock(resolved.block)) {
                        if (!Array.isArray(resolved.block.children)) {
                            resolved.block.children = [];
                        }

                        destinationList = resolved.block.children;
                        destinationIndex = destinationList.length;
                    } else {
                        destinationList = resolved.list;
                        destinationIndex = resolved.index + (target.position === 'after' ? 1 : 0);
                    }
                }

                if (source.list === destinationList && source.index < destinationIndex) {
                    destinationIndex -= 1;
                }

                destinationIndex = Math.max(0, Math.min(destinationList.length, destinationIndex));

                if (destinationList === state.blocks && item && item.type !== 'container') {
                    const wrapper = wrapBlockInContainer(item);
                    destinationList.splice(destinationIndex, 0, wrapper);
                    wrappedRoot = true;
                } else {
                    destinationList.splice(destinationIndex, 0, item);
                }

                if (destinationList === state.blocks) {
                    return wrappedRoot ? [destinationIndex, 0] : [destinationIndex];
                }

                if (target && target.position === 'inside' && target.targetPath) {
                    return target.targetPath.concat(destinationIndex);
                }

                if (target && target.targetPath) {
                    const base = target.targetPath.slice(0, -1);
                    return base.concat(destinationIndex);
                }

                return sourcePath;
            };

            const readDragPayload = (event) => {
                if (!(event.dataTransfer instanceof DataTransfer)) {
                    return null;
                }

                const raw = event.dataTransfer.getData('application/x-nexus-builder') || event.dataTransfer.getData('text/plain');
                if (!raw) {
                    return dragState;
                }

                try {
                    return JSON.parse(raw);
                } catch (_error) {
                    return dragState;
                }
            };

            addButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    insertBlock(button.getAttribute('data-builder-add') || 'text');
                    closeSidebarShell();
                    setSidebarTab('item');
                });
            });

            addButtons.forEach((button) => {
                button.setAttribute('draggable', 'true');

                button.addEventListener('dragstart', (event) => {
                    const type = button.getAttribute('data-builder-add') || 'text';
                    dragState = {
                        sourceType: 'palette',
                        type,
                        position: 'root',
                    };
                    if (event.dataTransfer) {
                        event.dataTransfer.effectAllowed = 'copy';
                        event.dataTransfer.setData('application/x-nexus-builder', JSON.stringify({ source: 'palette', type }));
                    }
                    button.classList.add('is-dragging');
                    setSidebarTab('items');
                });

                button.addEventListener('dragend', () => {
                    button.classList.remove('is-dragging');
                    clearDragState();
                });
            });

            sidebarTabTargets.forEach((button) => {
                button.addEventListener('click', () => {
                    setSidebarTab(button.getAttribute('data-editor-sidebar-tab-target') || 'items');
                });
            });

            sidebarTabs.forEach((button) => {
                button.addEventListener('click', () => {
                    setSidebarTab(button.getAttribute('data-editor-sidebar-tab') || 'document');
                });
            });

            if (structurePanel instanceof HTMLElement) {
                structurePanel.addEventListener('click', (event) => {
                    const target = event.target instanceof Element ? event.target.closest('[data-builder-structure-path]') : null;
                    if (!(target instanceof HTMLElement)) {
                        return;
                    }

                    const path = target.getAttribute('data-builder-structure-path') || '';
                    setSelectedPath(path);
                    setSidebarTab('item');
                });
            }

            if (resetButton) {
                resetButton.addEventListener('click', () => {
                    state = defaultDocument();
                    selectedPath = [];
                    rerender();
                });
            }

            if (jsonTrigger && jsonShell) {
                jsonTrigger.addEventListener('click', () => {
                    openShell(jsonShell, jsonShell.querySelector('[data-builder-source]'));
                });
            }

            if (sidebarOpen) {
                sidebarOpen.addEventListener('click', () => {
                    setSidebarTab('items');
                    openSidebarShell();
                });

                sidebarOpen.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        setSidebarTab('items');
                        openSidebarShell();
                    }
                });
            }

            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', () => {
                    closeSidebarShell();
                });
            }

            if (sidebarClose) {
                sidebarClose.addEventListener('click', () => {
                    closeSidebarShell();
                });
            }

            if (jsonClose && jsonShell) {
                jsonClose.addEventListener('click', () => closeShell(jsonShell));
            }

            jsonOverlay?.addEventListener('click', () => closeShell(jsonShell));

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') {
                    return;
                }

                if (jsonShell && !jsonShell.hidden) {
                    closeShell(jsonShell);
                } else if (sidebarShell && !sidebarShell.hidden) {
                    closeSidebarShell();
                }
            });

            source.addEventListener('input', () => {
                const raw = source.value.trim();
                if (raw === '') {
                    root.classList.remove('builder-has-error');
                    state = defaultDocument();
                    selectedPath = [];
                    rerender();
                    return;
                }

                try {
                    state = normalizeDocument(JSON.parse(raw));
                    clampSelectedPath();
                    root.classList.remove('builder-has-error');
                    rerender();
                } catch (_error) {
                    root.classList.add('builder-has-error');
                }
            });

            const handleCanvasDrop = (event) => {
                const payload = readDragPayload(event);
                if (!payload) {
                    return;
                }

                const target = getDropTargetFromEvent(event);
                if (!target) {
                    return;
                }

                event.preventDefault();

                let nextPath = null;
                if (payload.source === 'block' && Array.isArray(payload.path)) {
                    nextPath = moveBlockToTarget(payload.path, target);
                } else {
                    nextPath = insertBlockAt(payload.type || 'text', target);
                }

                clearDragState();

                if (Array.isArray(nextPath)) {
                    selectedPath = normalizePath(nextPath);
                    rerender();
                    setSidebarTab('item');
                }
            };

            const handleCanvasDragOver = (event) => {
                const payload = readDragPayload(event);
                if (!payload) {
                    return;
                }

                const target = getDropTargetFromEvent(event);
                if (!target) {
                    return;
                }

                event.preventDefault();
                if (event.dataTransfer) {
                    event.dataTransfer.dropEffect = payload.source === 'block' ? 'move' : 'copy';
                }

                setDragState({
                    sourceType: payload.source === 'block' ? 'block' : 'palette',
                    sourcePath: Array.isArray(payload.path) ? payload.path : null,
                    type: payload.type || 'text',
                    targetPath: target.targetPath,
                    position: target.position,
                });
            };

            const handleCanvasDragStart = (event) => {
                if (event.target instanceof Element && event.target.closest('[data-builder-action]')) {
                    event.preventDefault();
                    return;
                }

                const card = event.target instanceof Element ? event.target.closest('[data-builder-block]') : null;
                if (!card) {
                    return;
                }

                const path = normalizePath(card.getAttribute('data-builder-path') || '');
                const resolved = resolvePath(path);
                if (!resolved) {
                    return;
                }

                dragState = {
                    sourceType: 'block',
                    sourcePath: resolved.path.slice(),
                    type: resolved.block?.type || 'text',
                    position: 'root',
                };

                if (event.dataTransfer) {
                    event.dataTransfer.effectAllowed = 'move';
                    event.dataTransfer.setData('application/x-nexus-builder', JSON.stringify({
                        source: 'block',
                        path: resolved.path,
                        type: resolved.block?.type || 'text',
                    }));
                }
                card.classList.add('is-dragging');
            };

            const handleCanvasDragEnd = () => {
                clearDragState();
            };

            if (dragSurface) {
                dragSurface.addEventListener('dragstart', handleCanvasDragStart);
                dragSurface.addEventListener('dragend', handleCanvasDragEnd);
                dragSurface.addEventListener('dragover', handleCanvasDragOver);
                dragSurface.addEventListener('drop', handleCanvasDrop);
            }

            canvas.addEventListener('click', (event) => {
                const control = event.target.closest('[data-builder-action]');
                const inlineTarget = event.target instanceof Element ? event.target.closest('[data-builder-inline-edit="text"]') : null;
                if (control) {
                    event.preventDefault();
                    event.stopPropagation();
                    const shell = control.closest('[data-builder-path]');
                    if (!shell) {
                        return;
                    }

                    const path = normalizePath(shell.getAttribute('data-builder-path') || '');
                    const resolved = resolvePath(path);
                    if (!resolved) {
                        return;
                    }

                    const action = control.getAttribute('data-builder-action');
                    if (action === 'insert') {
                        const target = isContainerBlock(resolved.block)
                            ? { position: 'inside', targetPath: resolved.path }
                            : { position: 'after', targetPath: resolved.path };
                        selectedPath = insertBlockAt('container', target);
                    } else if (action === 'open-items') {
                        if (isContainerBlock(resolved.block)) {
                            selectedPath = resolved.path.slice();
                            rerender();
                        }
                        setSidebarTab('items');
                        openSidebarShell();
                    } else if (action === 'edit') {
                        selectedPath = resolved.path.slice();
                        setSidebarTab('item');
                    } else if (action === 'move-up' && resolved.index > 0) {
                        const [item] = resolved.list.splice(resolved.index, 1);
                        resolved.list.splice(resolved.index - 1, 0, item);
                        selectedPath = resolved.path.slice(0, -1).concat(resolved.index - 1);
                    } else if (action === 'move-down' && resolved.index < resolved.list.length - 1) {
                        const [item] = resolved.list.splice(resolved.index, 1);
                        resolved.list.splice(resolved.index + 1, 0, item);
                        selectedPath = resolved.path.slice(0, -1).concat(resolved.index + 1);
                    } else if (action === 'duplicate') {
                        resolved.list.splice(resolved.index + 1, 0, clone(resolved.block));
                        selectedPath = resolved.path.slice(0, -1).concat(resolved.index + 1);
                    } else if (action === 'remove') {
                        resolved.list.splice(resolved.index, 1);
                        if (resolved.list.length === 0) {
                            selectedPath = resolved.path.slice(0, -1);
                        } else if (resolved.index > 0) {
                            selectedPath = resolved.path.slice(0, -1).concat(resolved.index - 1);
                        } else {
                            selectedPath = resolved.path.slice(0, -1).concat(0);
                        }
                    } else {
                        return;
                    }
                    rerender();
                    return;
                }

                if (inlineTarget instanceof HTMLElement) {
                    const shell = inlineTarget.closest('[data-builder-path]');
                    if (!shell) {
                        return;
                    }

                    const path = normalizePath(shell.getAttribute('data-builder-path') || '');
                    const resolved = resolvePath(path);
                    if (!resolved) {
                        return;
                    }

                    if (!isSamePath(path, selectedPath)) {
                        selectedPath = path.slice();
                        applySelectedCanvasState();
                        renderProperties();
                        renderStructure();
                        sync();
                        setSidebarTab('item');
                    }

                    inlineTarget.focus({ preventScroll: true });
                    return;
                }

                const card = event.target.closest('[data-builder-block]');
                if (!card) {
                    return;
                }

                event.preventDefault();
                const path = normalizePath(card.getAttribute('data-builder-path') || '');
                if (path.length === 0) {
                    return;
                }

                setSelectedPath(path);
            });

            canvas.addEventListener('input', (event) => {
                const target = event.target instanceof Element ? event.target.closest('[data-builder-inline-edit="text"]') : null;
                if (!(target instanceof HTMLElement)) {
                    return;
                }

                const shell = target.closest('[data-builder-path]');
                if (!shell) {
                    return;
                }

                const path = normalizePath(shell.getAttribute('data-builder-path') || '');
                const resolved = resolvePath(path);
                if (!resolved || resolved.block?.type !== 'text') {
                    return;
                }

                const current = Object.assign({}, resolved.block, {
                    content: String(target.innerText ?? target.textContent ?? ''),
                });
                resolved.list[resolved.index] = normalizeBlock(current);

                if (!isSamePath(path, selectedPath)) {
                    selectedPath = path.slice();
                }

                applySelectedCanvasState();
                renderProperties();
                renderStructure();
                sync();
            });

            if (properties) {
                properties.addEventListener('mousedown', (event) => {
                    const target = event.target instanceof Element ? event.target.closest('[data-builder-richtext-command]') : null;
                    if (!target) {
                        return;
                    }

                    event.preventDefault();
                });

                properties.addEventListener('click', (event) => {
                    const target = event.target instanceof Element ? event.target.closest('[data-builder-action]') : null;
                    if (!target) {
                        const commandTarget = event.target instanceof Element ? event.target.closest('[data-builder-richtext-command]') : null;
                        if (!commandTarget) {
                            return;
                        }

                        event.preventDefault();
                        event.stopPropagation();

                        const command = commandTarget.getAttribute('data-builder-richtext-command');
                        const shell = commandTarget.closest('.builder-wysiwyg-shell');
                        const editor = shell ? shell.querySelector('[data-builder-field-role="wysiwyg"]') : null;
                        if (!(editor instanceof HTMLElement)) {
                            return;
                        }

                        editor.focus();

                        if (command === 'link') {
                            const currentSelection = window.getSelection ? window.getSelection() : null;
                            const defaultValue = currentSelection && currentSelection.toString().trim() !== '' ? '' : 'https://';
                            const href = window.prompt('Insira o link', defaultValue);
                            if (!href) {
                                return;
                            }

                            document.execCommand('createLink', false, href);
                        } else if (command) {
                            document.execCommand(command, false, null);
                        }

                        editor.dispatchEvent(new Event('input', { bubbles: true }));
                        editor.dispatchEvent(new Event('change', { bubbles: true }));
                        return;
                    }

                    event.preventDefault();
                    event.stopPropagation();

                    const action = target.getAttribute('data-builder-action');
                    if (action === 'background-upload') {
                        const uploadInput = target.parentElement ? target.parentElement.querySelector('[data-builder-upload-input]') : null;
                        if (uploadInput instanceof HTMLInputElement) {
                            uploadInput.click();
                        }
                        return;
                    }

                    if (action === 'edit') {
                        setSidebarTab('item');
                        const firstField = properties.querySelector('input, textarea, select');
                        if (firstField instanceof HTMLElement) {
                            firstField.focus();
                        }
                        return;
                    }

                    const resolved = getSelectedResolved();
                    if (!resolved) {
                        return;
                    }

                    if (action === 'move-up' && resolved.index > 0) {
                        const [item] = resolved.list.splice(resolved.index, 1);
                        resolved.list.splice(resolved.index - 1, 0, item);
                        selectedPath = resolved.path.slice(0, -1).concat(resolved.index - 1);
                        rerender();
                    } else if (action === 'move-down' && resolved.index < resolved.list.length - 1) {
                        const [item] = resolved.list.splice(resolved.index, 1);
                        resolved.list.splice(resolved.index + 1, 0, item);
                        selectedPath = resolved.path.slice(0, -1).concat(resolved.index + 1);
                        rerender();
                    }
                });

                properties.addEventListener('input', (event) => {
                    const target = event.target;
                    if (!(target instanceof HTMLElement)) {
                        return;
                    }

                    const field = target.getAttribute('data-builder-property');
                    if (!field) {
                        return;
                    }

                    if (target.matches('[data-builder-field-role="unit-range"], [data-builder-field-role="unit-number"]')) {
                        syncUnitFieldPeers(target, target.value);
                    }

                    applyPropertyChange(field, target);
                });

                properties.addEventListener('keydown', (event) => {
                    const target = event.target;
                    if (!(target instanceof HTMLElement) || !target.isContentEditable) {
                        return;
                    }

                    if (target.getAttribute('data-builder-field-role') !== 'wysiwyg') {
                        return;
                    }

                    if (event.key !== 'Enter' || event.shiftKey) {
                        return;
                    }

                    event.preventDefault();
                    document.execCommand('insertLineBreak');
                    target.dispatchEvent(new Event('input', { bubbles: true }));
                });

                properties.addEventListener('click', (event) => {
                    const target = event.target instanceof Element ? event.target.closest('[data-builder-property][data-builder-value]') : null;
                    if (!(target instanceof HTMLElement)) {
                        return;
                    }

                    event.preventDefault();
                    const field = target.getAttribute('data-builder-property');
                    if (!field) {
                        return;
                    }

                    applyPropertyChange(field, target);
                });

                properties.addEventListener('change', (event) => {
                    const target = event.target;
                    if (!(target instanceof HTMLElement)) {
                        return;
                    }

                    const field = target.getAttribute('data-builder-property');
                    if (!field) {
                        return;
                    }

                    applyPropertyChange(field, target);
                });

                properties.addEventListener('change', async (event) => {
                    const target = event.target;
                    if (!(target instanceof HTMLInputElement)) {
                        return;
                    }

                    if (!target.matches('[data-builder-upload-input]')) {
                        return;
                    }

                    try {
                        await uploadBackgroundImage(target);
                    } catch (error) {
                        window.console.error(error);
                        window.alert(error instanceof Error ? error.message : 'Nao foi possivel enviar a imagem.');
                    } finally {
                        target.value = '';
                    }
                });
            }

            rerender();
        });
    }
    const editorWorkspace = document.querySelector('[data-editor-workspace]');
    if (editorWorkspace) {
        const modeInput = document.querySelector('[data-editor-mode-input]');
        const modeButtons = Array.from(document.querySelectorAll('[data-editor-mode-toggle]'));
        const previewButtons = Array.from(document.querySelectorAll('[data-editor-preview-device]'));
        const modePanels = Array.from(editorWorkspace.querySelectorAll('[data-editor-mode-panel]'));
        const editorForm = document.querySelector('[data-editor-form]');
        const editorWysiwyg = document.querySelector('[data-editor-wysiwyg]');
        const editorTextarea = document.querySelector('[data-editor-textarea]');
        const editorStatusPill = document.querySelector('[data-editor-status-pill]');
        let editorPreviewLink = document.querySelector('[data-editor-preview-link]');
        let autosaveTimer = null;
        let autosavePending = false;

        const normalizeMode = (mode) => (mode === 'builder' ? 'builder' : 'text');
        const getEditorPageId = () => Number.parseInt((editorForm && editorForm.getAttribute('data-editor-page-id')) || '0', 10) || 0;
        const escapeHtml = (value) => String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#39;');
        const nextEditorItemId = () => {
            if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                return window.crypto.randomUUID();
            }

            return `item_${Math.random().toString(36).slice(2, 10)}${Date.now().toString(36)}`;
        };
        const encodeBuilderDocumentFromHtml = (html) => JSON.stringify({
            version: 1,
            type: 'page',
            settings: {
                layout: 'full',
                amp: true,
                colors: [],
                effects: [],
            },
            blocks: [
                {
                    type: 'html',
                    content: html || '',
                },
            ],
        }, null, 2);
        function renderBuilderBlockChildrenToHtml(children) {
            if (!Array.isArray(children) || children.length === 0) {
                return '';
            }

            return children.map((child) => renderBuilderBlockToHtml(child)).filter((item) => item !== '').join('');
        }
        function buildBlockCssRules(block) {
            if (!block || typeof block !== 'object') {
                return '';
            }

            const normalizedType = String(block.type || 'text');
            const itemId = String(block.id || nextEditorItemId());
            const safeItemId = itemId.replace(/\\/g, '\\\\').replace(/"/g, '\\"');
            const selector = `[data-item-id="${safeItemId}"]`;
            const innerSelector = `${selector} > .nexus-div-default__inner`;
            const rules = [];
            const innerRules = [];

            if (normalizedType === 'container') {
                const tag = ['div', 'section'].includes(String(block.tag || 'div')) ? String(block.tag || 'div') : 'div';
                const display = ['block', 'flex', 'grid'].includes(String(block.display || block.layout || 'flex')) ? String(block.display || block.layout || 'flex') : 'flex';
                const width = String(block.width || '').trim();
                rules.push(`display:${display}`);

                if (tag === 'section') {
                    const sectionWidth = width || '1200px';
                    rules.push('width:100%');
                    rules.push(`max-width:${sectionWidth}`);
                    rules.push('margin-left:auto');
                    rules.push('margin-right:auto');
                } else if (width !== '') {
                    rules.push(`width:${width}`);
                } else {
                    rules.push('width:100%');
                }

                const backgroundColor = String(block.background_color || '').trim();
                const backgroundImage = String(block.background_image || '').trim();
                const padding = String(block.padding || '').trim();
                const margin = String(block.margin || '').trim();
                const border = String(block.border || '').trim();

                if (backgroundColor !== '') {
                    rules.push(`background-color:${backgroundColor}`);
                }

                if (backgroundImage !== '') {
                    rules.push(`background-image:url("${backgroundImage}")`);
                    rules.push('background-repeat:no-repeat');
                    rules.push('background-position:center center');
                    rules.push('background-size:cover');
                }

                const paddingSpacing = buildSpacingCssValue(block, 'padding');
                const marginSpacing = buildSpacingCssValue(block, 'margin');

                if (paddingSpacing !== '') {
                    rules.push(`padding:${paddingSpacing}`);
                }

                if (marginSpacing !== '') {
                    rules.push(`margin:${marginSpacing}`);
                }

                if (border !== '') {
                    rules.push(`border:${border}`);
                }

                if (display === 'flex') {
                    innerRules.push('display:flex');
                    innerRules.push(`flex-direction:${String(block.direction || 'column')}`);
                    innerRules.push(`justify-content:${String(block.justify_content || 'flex-start')}`);
                    innerRules.push(`align-items:${String(block.align_items || 'stretch')}`);
                } else if (display === 'grid') {
                    innerRules.push('display:grid');
                    innerRules.push('grid-template-columns:repeat(auto-fit,minmax(240px,1fr))');
                    innerRules.push(`justify-content:${String(block.justify_content || 'flex-start')}`);
                    innerRules.push(`align-items:${String(block.align_items || 'stretch')}`);
                }

                const hasChildren = Array.isArray(block.children) && block.children.length > 0;
                const hasContent = String(block.content || '').trim() !== '';
                rules.push((hasChildren || hasContent) ? 'min-height:0' : 'min-height:80px');

                const gap = Math.max(0, Number.parseInt(block.gap, 10) || 16);
                if (gap > 0 && (display === 'flex' || display === 'grid')) {
                    innerRules.push(`gap:${gap}px`);
                }
            }

            if (normalizedType === 'spacer') {
                const height = Math.max(0, Number.parseInt(block.height, 10) || 32);
                if (height > 0) {
                    rules.push(`height:${height}px`);
                }
            }

            const output = [];
            if (rules.length > 0) {
                output.push(`${selector}{${rules.join(';')};}`);
            }

            if (innerRules.length > 0) {
                output.push(`${innerSelector}{${innerRules.join(';')};}`);
            }

            return output.join('\n');
        }
        function renderBuilderStylesFromBlocks(blocks) {
            if (!Array.isArray(blocks) || blocks.length === 0) {
                return '';
            }

            return blocks.map((block) => {
                const normalized = normalizeBlock(block);
                const currentRules = buildBlockCssRules(normalized);
                const childRules = Array.isArray(normalized.children) && normalized.children.length > 0
                    ? renderBuilderStylesFromBlocks(normalized.children)
                    : '';

                return [currentRules, childRules].filter(Boolean).join('\n');
            }).filter(Boolean).join('\n');
        }
        function renderBuilderBlockToHtml(block) {
            if (!block || typeof block !== 'object') {
                return '';
            }

            const type = String(block.type || 'text');
            const itemId = String(block.id || nextEditorItemId());
            const cssClass = String(block.css_class || '').trim();
            const itemClass = getBuilderItemClassName(block);
            const innerClass = getItemInnerClassName(block);
            const className = (base) => [base, itemClass, cssClass].filter(Boolean).join(' ').trim();

            if (type === 'container' || type === 'section' || type === 'column') {
                const tag = ['div', 'section'].includes(String(block.tag || 'div')) ? String(block.tag || 'div') : 'div';
                const content = String(block.content || '').trim();
                const children = renderBuilderBlockChildrenToHtml(Array.isArray(block.children) ? block.children : []);
                return `<${tag} class="${className('nexus-div-default')}" data-item-id="${escapeHtml(itemId)}"><div class="nexus-div-default__inner ${escapeHtml(innerClass)}">${content !== '' ? escapeHtml(content).replace(/\n/g, '<br>') : ''}${children}</div></${tag}>`;
            }

            if (type === 'html') {
                const content = String(block.content || '');
                return content !== '' ? `<div class="${className('nexus-html-default')}" data-item-id="${escapeHtml(itemId)}">${content}</div>` : '';
            }

            if (type === 'button') {
                const label = String(block.label || '').trim();
                const url = String(block.url || '').trim();
                if (label === '' || url === '') {
                    return '';
                }

                const target = String(block.target || '') === '_blank' ? ' target="_blank" rel="noreferrer noopener"' : '';
                return `<a class="${className('nexus-button-default')} nx-builder-button--${escapeHtml(String(block.variant || 'primary'))}" data-item-id="${escapeHtml(itemId)}" href="${escapeHtml(url)}"${target}>${escapeHtml(label)}</a>`;
            }

            if (type === 'image') {
                const src = String(block.src || '').trim();
                if (src === '') {
                    return '';
                }

                const alt = escapeHtml(block.alt || '');
                const caption = String(block.caption || '').trim();
                return `<figure class="${className('nexus-image-default')}" data-item-id="${escapeHtml(itemId)}"><img src="${escapeHtml(src)}" alt="${alt}" loading="lazy" decoding="async">${caption !== '' ? `<figcaption>${escapeHtml(caption)}</figcaption>` : ''}</figure>`;
            }

            if (type === 'spacer') {
                const height = Math.max(0, Number.parseInt(block.height, 10) || 32);
                return height > 0 ? `<div class="${className('nexus-spacer-default')}" data-item-id="${escapeHtml(itemId)}"></div>` : '';
            }

            if (type === 'heading' || type === 'text') {
                const text = String(block.content || block.text || '');
                let tag = String(block.tag || '').trim().toLowerCase();
                if (type === 'heading') {
                    tag = `h${Math.max(1, Math.min(6, Number.parseInt(block.level, 10) || 2))}`;
                }
                if (!/^h[1-6]$|^p$/.test(tag)) {
                    tag = 'p';
                }
                return text !== '' ? `<${tag} class="${className('nexus-text-default')}" data-item-id="${escapeHtml(itemId)}">${sanitizeRichTextHtml(text)}</${tag}>` : '';
            }

            return String(block.content || block.text || '');
        }
        const renderBuilderDocumentToHtml = (raw) => {
            const source = String(raw || '').trim();

            if (source === '') {
                return '';
            }

            if (!source.startsWith('{') && !source.startsWith('[')) {
                return source;
            }

            try {
                const decoded = JSON.parse(source);
                const blocks = Array.isArray(decoded?.blocks) ? decoded.blocks : [];
                if (blocks.length === 0) {
                    return '';
                }

                return blocks.map((block) => renderBuilderBlockToHtml(block)).filter((item) => item !== '').join('');
            } catch (_error) {
                return source;
            }
        };

        const syncEditorTextareaFromWysiwyg = () => {
            if (!editorWysiwyg || !editorTextarea) {
                return;
            }

            if (normalizeMode((modeInput && modeInput.value) || editorWorkspace.getAttribute('data-editor-mode') || 'text') === 'builder') {
                editorTextarea.value = encodeBuilderDocumentFromHtml(editorWysiwyg.innerHTML);
                return;
            }

            editorTextarea.value = editorWysiwyg.innerHTML;
        };
        const syncEditorWysiwygFromTextarea = () => {
            if (!editorWysiwyg || !editorTextarea) {
                return;
            }

            editorWysiwyg.innerHTML = renderBuilderDocumentToHtml(editorTextarea.value || '');
        };
        const syncEditorBody = () => {
            if (normalizeMode((modeInput && modeInput.value) || editorWorkspace.getAttribute('data-editor-mode') || 'text') === 'text') {
                syncEditorTextareaFromWysiwyg();
            }
        };
        const serializeEditorForm = () => {
            if (!editorForm) {
                return '';
            }

            syncEditorBody();
            return new URLSearchParams(new FormData(editorForm)).toString();
        };

        const syncPreviewLink = (href) => {
            if (!editorPreviewLink) {
                return;
            }

            if (editorPreviewLink.tagName === 'A') {
                editorPreviewLink.setAttribute('href', href);
                return;
            }

            const anchor = document.createElement('a');
            anchor.className = editorPreviewLink.className;
            anchor.setAttribute('data-editor-preview-link', '');
            anchor.setAttribute('href', href);
            anchor.setAttribute('target', '_blank');
            anchor.setAttribute('rel', 'noopener noreferrer');

            const ariaLabel = editorPreviewLink.getAttribute('aria-label');
            if (ariaLabel) {
                anchor.setAttribute('aria-label', ariaLabel);
            }

            const title = editorPreviewLink.getAttribute('title');
            if (title) {
                anchor.setAttribute('title', title);
            }

            anchor.innerHTML = editorPreviewLink.innerHTML;
            editorPreviewLink.replaceWith(anchor);
            editorPreviewLink = anchor;
        };

        const syncStatusPill = (status, label) => {
            if (!editorStatusPill || !label) {
                return;
            }

            editorStatusPill.textContent = label;
            editorStatusPill.classList.remove('is-published', 'is-scheduled', 'is-draft');

            if (status === 'published') {
                editorStatusPill.classList.add('is-published');
            } else if (status === 'scheduled') {
                editorStatusPill.classList.add('is-scheduled');
            } else {
                editorStatusPill.classList.add('is-draft');
            }
        };

        const applyAutosaveResponse = (payload) => {
            if (!payload || !payload.ok || !payload.page_id) {
                return;
            }

            editorForm.setAttribute('data-editor-page-id', String(payload.page_id));

            if (payload.edit_url) {
                editorForm.setAttribute('action', payload.edit_url);
                if (window.history && typeof window.history.replaceState === 'function') {
                    window.history.replaceState({}, '', payload.edit_url);
                }
            }

            if (payload.preview_url) {
                syncPreviewLink(payload.preview_url);
            }

            syncStatusPill(payload.status || '', payload.status_label || '');
        };

        const autosaveEditor = async () => {
            if (!editorForm || autosavePending) {
                return;
            }

            syncEditorBody();
            const currentSnapshot = serializeEditorForm();
            if (currentSnapshot === '' || currentSnapshot === editorForm.dataset.lastSavedSnapshot) {
                return;
            }

            autosavePending = true;

            try {
                const payload = new FormData(editorForm);
                payload.set('autosave', '1');

                const response = await window.fetch(editorForm.getAttribute('action') || window.location.href, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: payload,
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                applyAutosaveResponse(data);
                editorForm.dataset.lastSavedSnapshot = serializeEditorForm();
            } catch (_error) {
                // Silent autosave failures should not interrupt editing.
            } finally {
                autosavePending = false;
            }
        };

        const scheduleAutosave = () => {
            if (!editorForm) {
                return;
            }

            window.clearTimeout(autosaveTimer);
            autosaveTimer = window.setTimeout(() => {
                void autosaveEditor();
            }, 700);
        };

        const updatePanelControls = (panel, active) => {
            panel.querySelectorAll('input, textarea, select, button').forEach((control) => {
                if (control.hasAttribute('data-editor-mode-toggle')) {
                    return;
                }

                if (control === modeInput) {
                    return;
                }

                control.disabled = !active;
            });
        };

        const syncButtons = (mode) => {
            modeButtons.forEach((button) => {
                const active = button.getAttribute('data-editor-mode-toggle') === mode;
                button.classList.toggle('is-active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
        };

        const syncPreviewButtons = (device) => {
            previewButtons.forEach((button) => {
                const active = button.getAttribute('data-editor-preview-device') === device;
                button.classList.toggle('is-active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
        };

        const setMode = (mode) => {
            const nextMode = normalizeMode(mode);
            editorWorkspace.dataset.editorMode = nextMode;

            if (modeInput) {
                modeInput.value = nextMode;
            }

            if (nextMode === 'text') {
                syncEditorWysiwygFromTextarea();
                syncEditorTextareaFromWysiwyg();
            } else {
                syncEditorTextareaFromWysiwyg();
            }

            modePanels.forEach((panel) => {
                const active = panel.getAttribute('data-editor-mode-panel') === nextMode;
                panel.hidden = !active;
                updatePanelControls(panel, active);
            });

            syncButtons(nextMode);

            window.clearTimeout(autosaveTimer);
            void autosaveEditor();
        };

        const normalizeDevice = (device) => {
            if (device === 'notebook' || device === 'tablet' || device === 'cell') {
                return device;
            }

            return 'desktop';
        };

        const setPreviewDevice = (device) => {
            const nextDevice = normalizeDevice(device);
            editorWorkspace.dataset.editorDevice = nextDevice;
            syncPreviewButtons(nextDevice);
        };

        const initialMode = normalizeMode((modeInput && modeInput.value) || editorWorkspace.getAttribute('data-editor-mode') || 'text');
        syncEditorWysiwygFromTextarea();
        setMode(initialMode);
        setSidebarTab('document');
        setPreviewDevice(editorWorkspace.getAttribute('data-editor-device') || 'desktop');
        if (editorForm) {
            editorForm.dataset.lastSavedSnapshot = serializeEditorForm();
            editorForm.addEventListener('input', scheduleAutosave, true);
            editorForm.addEventListener('change', scheduleAutosave, true);
        }

        if (editorWysiwyg) {
            editorWysiwyg.addEventListener('input', () => {
                syncEditorTextareaFromWysiwyg();
                scheduleAutosave();
            });

            editorWysiwyg.addEventListener('blur', () => {
                syncEditorTextareaFromWysiwyg();
                scheduleAutosave();
            });
        }

        modeButtons.forEach((button) => {
            button.addEventListener('click', () => {
                setMode(button.getAttribute('data-editor-mode-toggle') || 'text');
            });
        });

        previewButtons.forEach((button) => {
            button.addEventListener('click', () => {
                setPreviewDevice(button.getAttribute('data-editor-preview-device') || 'desktop');
            });
        });
    }

    if (pageSearchForm && pageSearchInput) {
        const minLength = Number.parseInt(pageSearchInput.getAttribute('minlength') || '3', 10) || 3;
        let debounceId = null;

        const submitForm = () => {
            const resetPage = pageSearchForm.querySelector('input[name="paged"]');
            if (resetPage) {
                resetPage.value = '1';
            }

            if (typeof pageSearchForm.requestSubmit === 'function') {
                pageSearchForm.requestSubmit();
                return;
            }

            pageSearchForm.submit();
        };

        pageSearchInput.addEventListener('input', () => {
            window.clearTimeout(debounceId);
            debounceId = window.setTimeout(() => {
                const value = pageSearchInput.value.trim();
                if (value === '' || value.length >= minLength) {
                    submitForm();
                }
            }, 300);
        });
    }
}());

