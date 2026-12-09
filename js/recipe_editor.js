/*
 * Nutrition + Ingredients editors on the recipe page.
 * "Save" sends the change to api/save_recipe_content.php, which writes nutrition to
 * data/nutrition.json and ingredients to data/ingredients.json, then updates the page.
 */
document.addEventListener("DOMContentLoaded", () => {
    const nutritionEditor = document.getElementById("nutritionEditor");
    const ingredientsEditor = document.getElementById("ingredientsEditor");

    const ingredientList = document.getElementById("ingredientEditorList");
    const addIngredientButton = document.getElementById("addIngredient");
    const saveIngredientsButton = document.getElementById("saveIngredients");
    const ingredientStatus = document.getElementById("ingredientSaveStatus");

    const nutritionDefaultList = document.getElementById("nutritionDefaultList");
    const customNutritionList = document.getElementById("customNutritionList");
    const addCustomNutrientButton = document.getElementById("addCustomNutrient");
    const saveNutritionButton = document.getElementById("saveNutrition");
    const nutritionStatus = document.getElementById("nutritionSaveStatus");

    // The default nutrition fields come from includes/nutrition_schema.php.
    const SCHEMA = Array.isArray(window.RECIPE_NUTRITION_SCHEMA) ? window.RECIPE_NUTRITION_SCHEMA : [];
    const ALL_ITEMS = SCHEMA.flatMap(group => group.items);

    // Accepts "79" or "79 (10%)" (or "79 10%"); returns null, a number, or "79 (10%)".
    const NUTRIENT_PATTERN = /^(\d+(?:\.\d+)?)(?:\s*\(\s*(\d+(?:\.\d+)?)\s*%\s*\)|\s+(\d+(?:\.\d+)?)\s*%)?$/;
    function parseNutrient(text, label) {
        const raw = String(text ?? "").trim();
        if (raw === "") return null;
        const match = raw.match(NUTRIENT_PATTERN);
        if (!match) {
            throw new Error(`${label}: enter a number, or a number with a percentage like 79 (10%).`);
        }
        const amount = Number(match[1]);
        const percent = match[2] ?? match[3];
        return percent !== undefined ? `${amount} (${Number(percent)}%)` : amount;
    }

    // 79 + "g" -> "79g"      "79 (10%)" + "g" -> "79g (10%)"
    function formatNutrient(value, unit) {
        if (value === null || value === undefined || value === "") return "—";
        const match = String(value).trim().match(/^([\d.]+)\s*(\(.*\))$/);
        return match ? `${match[1]}${unit} ${match[2]}` : `${String(value).trim()}${unit}`;
    }

    // ---------- Saved state (what is currently stored on the server) ----------
    const saved = {
        ingredients: Array.isArray(window.COOKING_GUIDE_INITIAL_INGREDIENTS)
            ? window.COOKING_GUIDE_INITIAL_INGREDIENTS.map(String)
            : [],
        nutrition: {
            ...Object.fromEntries(ALL_ITEMS.map(item => [item.key, null])),
            ...(window.RECIPE_INITIAL_NUTRITION && !Array.isArray(window.RECIPE_INITIAL_NUTRITION)
                ? window.RECIPE_INITIAL_NUTRITION : {})
        },
        custom: Array.isArray(window.RECIPE_INITIAL_CUSTOM_NUTRITION)
            ? window.RECIPE_INITIAL_CUSTOM_NUTRITION.map(item => ({
                name: item.name || "", unit: item.unit || "", value: item.value ?? ""
            }))
            : []
    };

    // ---------- Working copies (what the open editor is changing) ----------
    let ingredients = [];
    let nutritionValues = {};   // default fields: { key: "79 (10%)" }
    let customRows = [];        // additional nutrients, in display order

    // ---------- Helpers ----------
    const clone = value => JSON.parse(JSON.stringify(value));

    function escapeHTML(value) {
        return String(value ?? "").replace(/[&<>"']/g, c => ({
            "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;"
        })[c]);
    }

    function showStatus(element, message, isError = false) {
        if (!element) return;
        element.textContent = message;
        element.classList.toggle("error", isError);
    }

    async function saveSection(section, data) {
        const url = window.RECIPE_SAVE_URL;
        const recipe = window.RECIPE_KEY;
        if (!url || !recipe) throw new Error("Save is not configured on this page.");

        let response;
        try {
            response = await fetch(url, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ recipe, section, data })
            });
        } catch (error) {
            throw new Error("Could not reach the server. Is the PHP server running?");
        }

        let result = null;
        try { result = await response.json(); } catch (error) { /* not JSON */ }

        if (!response.ok || !result || !result.ok) {
            throw new Error((result && result.error) || `Save failed (HTTP ${response.status}).`);
        }
        return result;
    }

    // ---------- Update the recipe page itself ----------
    function renderNutritionDisplay() {
        const container = document.getElementById("nutritionDisplay");
        if (!container) return;
        container.textContent = "";

        const addGroup = (title, rows) => {
            const heading = document.createElement("h3");
            heading.className = "nutrition-group-title";
            heading.textContent = title;
            const list = document.createElement("dl");
            list.className = "nutrition-list";
            rows.forEach(({ label, text, child }) => {
                const row = document.createElement("div");
                row.className = "nutrition-row" + (child ? " is-child" : "");
                const dt = document.createElement("dt");
                const dd = document.createElement("dd");
                dt.textContent = label;
                dd.textContent = text;
                row.append(dt, dd);
                list.appendChild(row);
            });
            container.append(heading, list);
        };

        SCHEMA.forEach(group => addGroup(group.title, group.items.map(item => ({
            label: item.label,
            text: formatNutrient(saved.nutrition[item.key], item.unit),
            child: !!item.child
        }))));

        const named = saved.custom.filter(item => String(item.name).trim());
        if (named.length) {
            addGroup("Additional Nutrients", named.map(item => ({
                label: item.name,
                text: formatNutrient(item.value, String(item.unit || "").trim())
            })));
        }
    }

    function renderIngredientsDisplay() {
        const list = document.getElementById("ingredientsList");
        if (!list) return;
        list.textContent = "";
        saved.ingredients.forEach(text => {
            const li = document.createElement("li");
            const label = document.createElement("label");
            label.className = "prep-check-item";
            const box = document.createElement("input");
            box.type = "checkbox";
            const span = document.createElement("span");
            span.textContent = text;
            label.append(box, span);
            li.appendChild(label);
            list.appendChild(li);
        });
    }

    // ---------- Open / close ----------
    function openEditor(type) {
        if (type === "ingredients" && ingredientsEditor) {
            ingredients = clone(saved.ingredients);   // always start from what is saved
            showStatus(ingredientStatus, "");
            renderIngredients();
            ingredientsEditor.hidden = false;
            ingredientsEditor.setAttribute("aria-hidden", "false");
        }
        if (type === "nutrition" && nutritionEditor) {
            nutritionValues = Object.fromEntries(ALL_ITEMS.map(item => [item.key, saved.nutrition[item.key] ?? ""]));
            customRows = clone(saved.custom);
            showStatus(nutritionStatus, "");
            renderNutritionDefaults();
            renderCustomRows();
            nutritionEditor.hidden = false;
            nutritionEditor.setAttribute("aria-hidden", "false");
        }
        document.body.classList.add("editor-modal-open");
    }

    function closeEditor(editor) {
        if (!editor) return;
        editor.hidden = true;
        editor.setAttribute("aria-hidden", "true");
        if (!document.querySelector(".guide-editor:not([hidden])")) {
            document.body.classList.remove("editor-modal-open");
        }
    }

    document.querySelectorAll("[data-open-recipe-editor]").forEach(button => {
        button.addEventListener("click", () => openEditor(button.dataset.openRecipeEditor));
    });
    document.querySelectorAll("[data-close-editor]").forEach(button => {
        button.addEventListener("click", () => closeEditor(document.getElementById(button.dataset.closeEditor)));
    });
    document.querySelectorAll(".guide-editor").forEach(editor => {
        editor.addEventListener("click", event => {
            if (event.target === editor) closeEditor(editor);
        });
    });
    document.addEventListener("keydown", event => {
        if (event.key !== "Escape") return;
        document.querySelectorAll(".guide-editor:not([hidden])").forEach(closeEditor);
    });

    // ---------- Ingredients editor ----------
    function renderIngredients() {
        if (!ingredientList) return;
        if (ingredients.length === 0) {
            ingredientList.innerHTML = '<p class="editor-empty">No ingredients yet. Select "Add Ingredient" to create one.</p>';
            return;
        }
        ingredientList.innerHTML = ingredients.map((ingredient, index) => `
            <div class="ingredient-editor-row" data-ingredient-index="${index}">
                <label>
                    Ingredient ${index + 1}
                    <input type="text" data-ingredient-field value="${escapeHTML(ingredient)}"
                           maxlength="180" placeholder="Enter ingredient and quantity">
                </label>
                <div class="ingredient-order-controls">
                    <button type="button" data-ingredient-move="-1" ${index === 0 ? "disabled" : ""} aria-label="Move ingredient up">↑</button>
                    <button type="button" data-ingredient-move="1" ${index === ingredients.length - 1 ? "disabled" : ""} aria-label="Move ingredient down">↓</button>
                    <button type="button" data-ingredient-delete aria-label="Remove ingredient">Remove</button>
                </div>
            </div>
        `).join("");
    }

    addIngredientButton?.addEventListener("click", () => {
        ingredients.push("");
        renderIngredients();
        const inputs = ingredientList.querySelectorAll("[data-ingredient-field]");
        inputs[inputs.length - 1]?.focus();
    });

    ingredientList?.addEventListener("input", event => {
        if (!event.target.matches("[data-ingredient-field]")) return;
        const row = event.target.closest("[data-ingredient-index]");
        if (row) ingredients[Number(row.dataset.ingredientIndex)] = event.target.value;
    });

    ingredientList?.addEventListener("click", event => {
        const row = event.target.closest("[data-ingredient-index]");
        if (!row) return;
        const index = Number(row.dataset.ingredientIndex);

        if (event.target.closest("[data-ingredient-delete]")) {
            ingredients.splice(index, 1);
            renderIngredients();
            return;
        }
        const moveButton = event.target.closest("[data-ingredient-move]");
        if (moveButton) {
            const newIndex = index + Number(moveButton.dataset.ingredientMove);
            if (newIndex < 0 || newIndex >= ingredients.length) return;
            [ingredients[index], ingredients[newIndex]] = [ingredients[newIndex], ingredients[index]];
            renderIngredients();
        }
    });

    saveIngredientsButton?.addEventListener("click", async () => {
        const cleaned = ingredients.map(item => String(item).trim()).filter(Boolean);
        saveIngredientsButton.disabled = true;
        showStatus(ingredientStatus, "Saving…");
        try {
            const result = await saveSection("ingredients", cleaned);
            saved.ingredients = result.ingredients;
            ingredients = clone(saved.ingredients);
            renderIngredients();
            renderIngredientsDisplay();
            showStatus(ingredientStatus, "Saved. The recipe page has been updated.");
        } catch (error) {
            showStatus(ingredientStatus, error.message, true);
        } finally {
            saveIngredientsButton.disabled = false;
        }
    });

    // ---------- Nutrition editor ----------
    function renderNutritionDefaults() {
        if (!nutritionDefaultList) return;
        nutritionDefaultList.innerHTML = SCHEMA.map(group => `
            <h3 class="nutrition-default-title">${escapeHTML(group.title)}</h3>
            ${group.items.map(item => `
                <div class="nutrition-default-row${item.child ? " is-child" : ""}">
                    <label for="nut-${item.key}">${escapeHTML(item.label)}</label>
                    <input type="text" id="nut-${item.key}" inputmode="decimal" autocomplete="off"
                           data-nutrition-key="${item.key}" value="${escapeHTML(nutritionValues[item.key])}"
                           placeholder="e.g. 79 or 79 (10%)">
                    <span class="unit">${escapeHTML(item.unit)}</span>
                </div>`).join("")}
        `).join("");
    }

    nutritionDefaultList?.addEventListener("input", event => {
        const key = event.target.dataset.nutritionKey;
        if (key) nutritionValues[key] = event.target.value;
    });

    function renderCustomRows(focusIndex = null) {
        if (!customNutritionList) return;
        if (customRows.length === 0) {
            customNutritionList.innerHTML = '<p class="editor-empty">No additional nutrients yet.</p>';
            return;
        }
        customNutritionList.innerHTML = customRows.map((row, index) => `
            <div class="custom-nutrition-row is-draggable" data-row-index="${index}">
                <button type="button" class="drag-handle" data-drag-handle
                        aria-label="Drag to reorder (or use the up and down arrow keys)"
                        title="Drag to reorder">⋮⋮</button>
                <label>Nutrient Name
                    <input type="text" data-row-field="name" value="${escapeHTML(row.name)}" placeholder="e.g. Vitamin D">
                </label>
                <label>Unit
                    <input type="text" data-row-field="unit" value="${escapeHTML(row.unit)}" placeholder="e.g. mcg">
                </label>
                <label>Value
                    <input type="text" inputmode="decimal" autocomplete="off" data-row-field="value"
                           value="${escapeHTML(row.value)}" placeholder="e.g. 20 or 20 (100%)">
                </label>
                <div class="ingredient-order-controls">
                    <button type="button" data-row-delete aria-label="Remove nutrient">Remove</button>
                </div>
            </div>
        `).join("");
        if (focusIndex !== null) {
            customNutritionList.querySelector(`[data-row-index="${focusIndex}"] [data-drag-handle]`)?.focus();
        }
    }

    addCustomNutrientButton?.addEventListener("click", () => {
        customRows.push({ name: "", unit: "", value: "" });
        renderCustomRows();
        const inputs = customNutritionList.querySelectorAll('[data-row-field="name"]');
        inputs[inputs.length - 1]?.focus();
    });

    customNutritionList?.addEventListener("input", event => {
        const field = event.target.dataset.rowField;
        const row = event.target.closest("[data-row-index]");
        if (field && row) customRows[Number(row.dataset.rowIndex)][field] = event.target.value;
    });

    customNutritionList?.addEventListener("click", event => {
        if (!event.target.closest("[data-row-delete]")) return;
        const row = event.target.closest("[data-row-index]");
        if (!row) return;
        customRows.splice(Number(row.dataset.rowIndex), 1);
        renderCustomRows();
    });

    // ----- Drag to reorder (works with mouse, finger and pen) -----
    let drag = null;

    customNutritionList?.addEventListener("pointerdown", event => {
        const handle = event.target.closest("[data-drag-handle]");
        if (!handle || (event.pointerType === "mouse" && event.button !== 0)) return;
        const row = handle.closest("[data-row-index]");
        if (!row) return;
        event.preventDefault();
        drag = { row, handle, pointerId: event.pointerId };
        row.classList.add("dragging");
        document.body.classList.add("is-dragging-nutrient");
        handle.setPointerCapture?.(event.pointerId);
    });

    customNutritionList?.addEventListener("pointermove", event => {
        if (!drag || event.pointerId !== drag.pointerId) return;
        const others = [...customNutritionList.querySelectorAll("[data-row-index]")].filter(r => r !== drag.row);
        // Drop the row just above the first row whose middle is below the pointer.
        const next = others.find(r => {
            const box = r.getBoundingClientRect();
            return event.clientY < box.top + box.height / 2;
        });
        if (next) {
            if (drag.row.nextElementSibling !== next) customNutritionList.insertBefore(drag.row, next);
        } else if (customNutritionList.lastElementChild !== drag.row) {
            customNutritionList.appendChild(drag.row);
        }
    });

    function finishDrag(event) {
        if (!drag || event.pointerId !== drag.pointerId) return;
        drag.row.classList.remove("dragging");
        document.body.classList.remove("is-dragging-nutrient");
        const newOrder = [...customNutritionList.querySelectorAll("[data-row-index]")]
            .map(r => Number(r.dataset.rowIndex));
        const movedTo = newOrder.indexOf(Number(drag.row.dataset.rowIndex));
        customRows = newOrder.map(i => customRows[i]);
        drag = null;
        renderCustomRows(movedTo);
    }
    customNutritionList?.addEventListener("pointerup", finishDrag);
    customNutritionList?.addEventListener("pointercancel", finishDrag);

    // Keyboard alternative: focus the handle, then press the up or down arrow.
    customNutritionList?.addEventListener("keydown", event => {
        if (!event.target.matches("[data-drag-handle]")) return;
        if (event.key !== "ArrowUp" && event.key !== "ArrowDown") return;
        event.preventDefault();
        const index = Number(event.target.closest("[data-row-index]").dataset.rowIndex);
        const target = index + (event.key === "ArrowUp" ? -1 : 1);
        if (target < 0 || target >= customRows.length) return;
        [customRows[index], customRows[target]] = [customRows[target], customRows[index]];
        renderCustomRows(target);
    });

    saveNutritionButton?.addEventListener("click", async () => {
        let payload;
        try {
            payload = {
                nutrition: Object.fromEntries(ALL_ITEMS.map(item =>
                    [item.key, parseNutrient(nutritionValues[item.key], item.label)])),
                custom_nutrition: customRows
                    .filter(row => String(row.name).trim() !== "")   // unnamed rows are dropped
                    .map(row => ({
                        name: String(row.name).trim(),
                        unit: String(row.unit).trim(),
                        value: parseNutrient(row.value, String(row.name).trim())
                    }))
            };
        } catch (error) {
            showStatus(nutritionStatus, error.message, true);
            return;
        }

        saveNutritionButton.disabled = true;
        showStatus(nutritionStatus, "Saving…");
        try {
            const result = await saveSection("nutrition", payload);
            saved.nutrition = result.nutrition;
            saved.custom = result.custom_nutrition.map(i => ({ ...i, value: i.value ?? "" }));
            nutritionValues = Object.fromEntries(ALL_ITEMS.map(item => [item.key, saved.nutrition[item.key] ?? ""]));
            customRows = clone(saved.custom);
            renderNutritionDefaults();
            renderCustomRows();
            renderNutritionDisplay();
            showStatus(nutritionStatus, "Saved. The recipe page has been updated.");
        } catch (error) {
            showStatus(nutritionStatus, error.message, true);
        } finally {
            saveNutritionButton.disabled = false;
        }
    });
});
