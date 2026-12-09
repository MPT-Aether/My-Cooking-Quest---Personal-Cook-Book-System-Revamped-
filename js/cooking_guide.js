document.addEventListener("DOMContentLoaded", () => {
  const root = document.getElementById("cookingGuide");
  if (!root) return;

  const recipeKey = root.dataset.recipe;

  // Which procedure is this? "default" (DCP), "ugcp" (someone's shared version) or "new" (creating one)
  const mode = window.GUIDE_MODE || { type: "default" };
  const identity = window.mcqAuth.identity();
  const saveLabel = mode.type === "default" ? "Save Instructions" : "Save Procedure";
  const ugcpUrl = (query) => `${window.UGCP_URL}?${query}`;

  async function ugcpPost(payload) {
    const response = await fetch(window.UGCP_URL, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        recipe: recipeKey,
        client: { id: identity.id, name: identity.name },
        ...payload,
      }),
    });
    let result = null;
    try { result = await response.json(); } catch (error) { /* not JSON */ }
    if (!response.ok || !result || !result.ok) {
      throw new Error((result && result.error) || `Request failed (HTTP ${response.status}).`);
    }
    return result;
  }
  const $ = (id) => document.getElementById(id);

  // Steps come from the server (saved JSON, or the recipe's defaults).
  let steps = (Array.isArray(window.COOKING_GUIDE_INITIAL_STEPS)
    ? window.COOKING_GUIDE_INITIAL_STEPS
    : []).map((step) => ({ ...step }));
  let currentStep = 0;
  let dirty = false;

  // Old versions kept a browser-only draft that could hide saved changes.
  try { localStorage.removeItem("mcq_recipe_content_draft"); } catch (error) { /* ignore */ }

  const escapeHtml = (value) =>
    String(value ?? "").replace(/[&<>"']/g, (character) => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#39;",
    })[character]);

  function setStatus(message, isError = false) {
    const status = $("saveStatus");
    if (!status) return;
    status.textContent = message;
    status.classList.toggle("error", isError);
  }

  function markDirty() {
    dirty = true;
    setStatus(`Unsaved changes — select ${saveLabel} to keep them.`);
  }

  async function saveSteps() {
    const button = $("saveSteps");
    button.disabled = true;
    setStatus("Saving…");
    try {
      if (mode.type === "default") {
        // The Default Cooking Procedure is stored with the recipe (data/instructions.json)
        const response = await fetch(window.RECIPE_SAVE_URL, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ recipe: recipeKey, section: "steps", data: steps }),
        });
        let result = null;
        try { result = await response.json(); } catch (error) { /* not JSON */ }
        if (!response.ok || !result || !result.ok) {
          throw new Error((result && result.error) || `Save failed (HTTP ${response.status}).`);
        }
        steps = result.steps;
        setStatus("Saved. These instructions will now appear for this recipe.");
      } else {
        const name = $("procedureName").value.trim();
        if (!name) throw new Error("Give your procedure a name first.");

        if (mode.type === "new") {
          // Share a brand new procedure, then open it
          const result = await ugcpPost({ action: "create", name, steps });
          window.location.href = `cooking_guide.php?recipe=${encodeURIComponent(recipeKey)}&procedure=${encodeURIComponent(result.procedure.id)}`;
          return;
        }

        const result = await ugcpPost({ action: "update", id: mode.procedureId, name, steps });
        steps = result.procedure.steps;
        const heading = $("procedureHeading");
        if (heading) heading.textContent = result.procedure.name;
        setStatus("Saved. Everyone can now see your changes.");
      }

      window.COOKING_GUIDE_INITIAL_STEPS = steps.map((step) => ({ ...step }));
      currentStep = Math.min(currentStep, Math.max(steps.length - 1, 0));
      dirty = false;
      renderEditor();
      renderFlashcard();
    } catch (error) {
      const offline = error instanceof TypeError;
      setStatus(offline ? "Could not reach the server. Is the PHP server running?" : error.message, true);
    } finally {
      button.disabled = false;
    }
  }

  function downloadBackup() {
    const blob = new Blob([JSON.stringify({ [recipeKey]: { steps } }, null, 2)], { type: "application/json" });
    const objectUrl = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = objectUrl;
    link.download = `${recipeKey}_instructions_backup.json`;
    document.body.appendChild(link);
    link.click();
    link.remove();
    window.setTimeout(() => URL.revokeObjectURL(objectUrl), 1000);
    setStatus("Backup downloaded. This is only a copy; use the Save button to keep changes on the site.");
  }

  function renderFlashcard() {
    const total = steps.length;
    const step = steps[currentStep];

    $("stepCounter").textContent = total
      ? `Step ${currentStep + 1} of ${total}`
      : "No steps yet";

    const stepJump = $("stepJump");
    stepJump.innerHTML = total
      ? steps.map((item, index) => {
          const rawTitle = String(item.title || "").trim();
          // Titles sometimes already contain their step number (e.g. "Step 1").
          // Strip that prefix because the Jump To option supplies the number itself.
          let cleanTitle = rawTitle;
          const numberedTitlePrefix = /^step\s+\d+\s*(?:[-–—:.)]\s*)?/i;
          while (numberedTitlePrefix.test(cleanTitle)) {
            cleanTitle = cleanTitle.replace(numberedTitlePrefix, "").trim();
          }
          return `<option value="${index}">Step ${index + 1}${cleanTitle ? ` — ${escapeHtml(cleanTitle)}` : ""}</option>`;
        }).join("")
      : '<option value="">No steps</option>';
    stepJump.value = total ? String(currentStep) : "";
    stepJump.disabled = total < 2;

    const progress = total ? Math.round(((currentStep + 1) / total) * 100) : 0;
    $("stepProgressLabel").textContent = total
      ? `${progress}% through guide`
      : "0% completed";
    $("guideProgressBar").style.width = `${progress}%`;

    $("stepTitle").textContent = step?.title || (total ? `Step ${currentStep + 1}` : "No cooking instructions yet");
    $("stepDescription").textContent = step?.description || "Choose Edit Instructions to add your first cooking step.";

    const image = $("stepImage");
    const placeholder = $("noStepImage");

    if (step?.image) {
      image.src = step.image;
      image.hidden = false;
      placeholder.hidden = true;
      image.onerror = () => {
        image.hidden = true;
        placeholder.hidden = false;
        placeholder.textContent = "This image could not be displayed. Replace it in Edit Instructions.";
      };
    } else {
      image.removeAttribute("src");
      image.hidden = true;
      placeholder.hidden = false;
      placeholder.textContent = "No illustration has been added for this step yet.";
    }

    $("previousStep").disabled = total === 0 || currentStep === 0;
    $("nextStep").disabled = total === 0 || currentStep >= total - 1;
    $("nextStep").textContent = total && currentStep === total - 1
      ? "Guide Complete ✓"
      : "Next Step →";
  }

  function renderEditor() {
    $("stepEditorList").innerHTML = steps.map((step, index) => `
      <article class="step-editor-card" data-index="${index}">
        <div class="step-editor-card-top">
          <strong>Step ${index + 1}</strong>
          <div class="step-order-controls">
            <button type="button" data-move="-1" ${index === 0 ? "disabled" : ""} aria-label="Move step up">↑</button>
            <button type="button" data-move="1" ${index === steps.length - 1 ? "disabled" : ""} aria-label="Move step down">↓</button>
            <button type="button" data-delete="${index}" class="delete-step">Delete</button>
          </div>
        </div>

        <label>
          Step title
          <input type="text" data-field="title" value="${escapeHtml(step.title)}" maxlength="120">
        </label>

        <label>
          Instructions
          <textarea data-field="description" rows="4" maxlength="3000">${escapeHtml(step.description)}</textarea>
        </label>

        <div class="step-image-editor">
          ${step.image
            ? `<img src="${escapeHtml(step.image)}" alt="Illustration for step ${index + 1}">`
            : "<span>No image uploaded</span>"}
          <label class="upload-label">
            Upload illustration
            <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" data-upload="${index}">
          </label>
          ${step.image
            ? `<button type="button" class="remove-step-image" data-remove-image="${index}">Remove image</button>`
            : ""}
        </div>
      </article>
    `).join("") || `
      <p class="editor-empty">No steps yet. Select “Add Step” to create the first instruction.</p>
    `;
  }

  $("previousStep").addEventListener("click", () => {
    if (currentStep > 0) {
      currentStep -= 1;
      renderFlashcard();
    }
  });

  $("nextStep").addEventListener("click", () => {
    if (currentStep < steps.length - 1) {
      currentStep += 1;
      renderFlashcard();
    }
  });

  function openModal() {
    const editor = $("guideEditor");
    editor.hidden = false;
    editor.setAttribute("aria-hidden", "false");
    document.body.classList.add("editor-modal-open");
    renderEditor();
    $("closeEditor")?.focus();
  }

  function closeModal() {
    if (dirty) {
      if (!window.confirm("You have unsaved changes. Close without saving them?")) return;
      steps = (window.COOKING_GUIDE_INITIAL_STEPS || []).map((step) => ({ ...step }));
      currentStep = Math.min(currentStep, Math.max(steps.length - 1, 0));
      dirty = false;
      setStatus("");
      if (mode.type !== "default") $("procedureName").value = mode.name || "";
      renderFlashcard();
    }
    const editor = $("guideEditor");
    editor.hidden = true;
    editor.setAttribute("aria-hidden", "true");
    document.body.classList.remove("editor-modal-open");
    $("editModeToggle")?.focus();
  }

  $("editModeToggle").addEventListener("click", openModal);
  $("closeEditor").addEventListener("click", closeModal);
  $("guideEditor").addEventListener("click", (event) => {
    if (event.target === $("guideEditor")) closeModal();
  });
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !$("guideEditor").hidden) closeModal();
  });

  $("stepJump").addEventListener("change", (event) => {
    const targetStep = Number(event.target.value);
    if (Number.isInteger(targetStep) && targetStep >= 0 && targetStep < steps.length) {
      currentStep = targetStep;
      renderFlashcard();
    }
  });

  $("addStep").addEventListener("click", () => {
    steps.push({
      id: `step-${Date.now()}`,
      title: `Step ${steps.length + 1}`,
      description: "",
      image: "",
    });
    currentStep = steps.length - 1;
    renderEditor();
    renderFlashcard();
    markDirty();
  });

  $("stepEditorList").addEventListener("input", (event) => {
    const card = event.target.closest("[data-index]");
    if (!card || !event.target.dataset.field) return;

    const index = Number(card.dataset.index);
    steps[index][event.target.dataset.field] = event.target.value;
    currentStep = index;
    renderFlashcard();
    markDirty();
  });

  $("stepEditorList").addEventListener("click", (event) => {
    const deleteIndex = event.target.dataset.delete;
    const removeImageIndex = event.target.dataset.removeImage;
    const moveDirection = event.target.dataset.move;
    const card = event.target.closest("[data-index]");

    if (deleteIndex !== undefined) {
      const index = Number(deleteIndex);
      if (window.confirm(`Delete Step ${index + 1}?`)) {
        steps.splice(index, 1);
        currentStep = Math.min(currentStep, Math.max(steps.length - 1, 0));
        renderEditor();
        renderFlashcard();
        markDirty();
      }
      return;
    }

    if (removeImageIndex !== undefined) {
      const index = Number(removeImageIndex);
      steps[index].image = "";
      renderEditor();
      renderFlashcard();
      markDirty();
      return;
    }

    if (moveDirection && card) {
      const from = Number(card.dataset.index);
      const to = from + Number(moveDirection);

      if (to >= 0 && to < steps.length) {
        [steps[from], steps[to]] = [steps[to], steps[from]];
        currentStep = to;
        renderEditor();
        renderFlashcard();
        markDirty();
      }
    }
  });

  // Images are encoded as data URLs and included in instructions.json.
  // This avoids a server upload endpoint, but keep each image under 2 MB.
  $("stepEditorList").addEventListener("change", (event) => {
    const input = event.target;
    if (!input.matches("[data-upload]") || !input.files?.[0]) return;

    const file = input.files[0];
    const index = Number(input.dataset.upload);
    const allowedTypes = ["image/jpeg", "image/png", "image/webp", "image/gif"];

    if (!allowedTypes.includes(file.type)) {
      setStatus("Choose a JPG, PNG, WEBP, or GIF image.", true);
      input.value = "";
      return;
    }

    if (file.size > 2 * 1024 * 1024) {
      setStatus("Choose an image or GIF smaller than 2 MB so the JSON file stays manageable.", true);
      input.value = "";
      return;
    }

    const reader = new FileReader();
    input.disabled = true;
    setStatus("Reading image…");

    reader.onload = () => {
      steps[index].image = String(reader.result || "");
      renderEditor();
      renderFlashcard();
      markDirty();
    };

    reader.onerror = () => {
      setStatus("The image could not be read.", true);
    };

    reader.onloadend = () => {
      input.disabled = false;
    };

    reader.readAsDataURL(file);
  });

  $("procedureName")?.addEventListener("input", markDirty);
  $("saveSteps").addEventListener("click", saveSteps);
  $("exportBackup").addEventListener("click", downloadBackup);

  $("importJsonButton").addEventListener("click", () => $("importJsonFile").click());

  // Loads the steps for THIS recipe from a backup file into the editor.
  $("importJsonFile").addEventListener("change", async (event) => {
    const file = event.target.files?.[0];
    if (!file) return;
    try {
      const imported = JSON.parse(await file.text());
      const record = imported && typeof imported === "object" ? imported[recipeKey] : null;
      if (!record || !Array.isArray(record.steps)) {
        throw new Error("That file has no steps for this recipe.");
      }
      steps = record.steps.map((step) => ({ id: "", title: "", description: "", image: "", ...step }));
      currentStep = 0;
      renderEditor();
      renderFlashcard();
      markDirty();
    } catch (error) {
      setStatus(`Import failed: ${error.message}`, true);
    } finally {
      event.target.value = "";
    }
  });

  renderEditor();
  renderFlashcard();

  // ---------- Extras for shared (UGCP) procedures ----------
  if (mode.type === "ugcp") {
    const likeBtn = $("likeBtn");
    const likeCount = $("likeCount");
    const interactionText = $("interactionText");
    const plural = (n, one, many) => `${n} ${n === 1 ? one : many}`;
    let liked = false;

    function showSocial(p) {
      liked = p.liked;
      likeCount.textContent = p.likes;
      likeBtn.setAttribute("aria-pressed", String(liked));
      likeBtn.classList.toggle("is-liked", liked);
      interactionText.textContent = plural(p.interactions, "interaction", "interactions");
      // Only the cook who shared it can edit or delete it (the server checks this too)
      $("editModeToggle").hidden = !p.mine;
      const deleteBtn = $("deleteProcedure");
      if (deleteBtn) deleteBtn.hidden = !p.mine;
    }

    likeBtn.addEventListener("click", async () => {
      likeBtn.disabled = true;
      try {
        const result = await ugcpPost({ action: liked ? "unlike" : "like", id: mode.procedureId });
        showSocial(result.procedure);
      } catch (error) {
        interactionText.textContent = error.message;
      } finally {
        likeBtn.disabled = false;
      }
    });

    $("deleteProcedure")?.addEventListener("click", async () => {
      if (!window.confirm("Delete this procedure for everyone? This cannot be undone.")) return;
      try {
        await ugcpPost({ action: "delete", id: mode.procedureId });
        window.location.href = `cooking_guide.php?recipe=${encodeURIComponent(recipeKey)}`;
      } catch (error) {
        setStatus(error.message, true);
      }
    });

    // Count one interaction per visit session, then show the current numbers
    (async () => {
      try {
        const seenKey = `mcq_seen_${mode.procedureId}`;
        if (!sessionStorage.getItem(seenKey)) {
          sessionStorage.setItem(seenKey, "1");
          showSocial((await ugcpPost({ action: "interact", id: mode.procedureId })).procedure);
        } else {
          const response = await fetch(
            ugcpUrl(`recipe=${encodeURIComponent(recipeKey)}&id=${encodeURIComponent(mode.procedureId)}&client=${encodeURIComponent(identity.id)}`)
          );
          showSocial((await response.json()).procedure);
        }
      } catch (error) {
        interactionText.textContent = "";
      }
    })();
  }

  // Creating a new procedure: open the editor straight away
  if (mode.type === "new") openModal();
});
