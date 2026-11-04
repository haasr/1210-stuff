/*
 * Tiny modal helper used by the "server received" box and the Terms of Service box.
 *
 * Markup rules:
 *   <div class="modal" id="something" tabindex="-1"> ... </div>
 *   <button data-open-modal="something">   opens it
 *   <button data-close>                    (inside the modal) closes it
 */
let modalOpener = null; // remember what had focus so we can give it back

function openModal(id) {
	const modal = document.getElementById(id);
	modalOpener = document.activeElement;
	modal.style.display = "block";
	// Important keyboard accessibility note: the modal must be focused when it
	// opens (it has tabindex="-1" in the HTML so this is allowed).
	modal.focus();
}

function closeModal(modal) {
	modal.style.display = "none";
	// Return focus to whatever opened the modal
	if (modalOpener && modalOpener !== document.body) {
		modalOpener.focus();
	}
}

document.querySelectorAll("[data-open-modal]").forEach(button => {
	button.addEventListener("click", () => openModal(button.dataset.openModal));
});

document.querySelectorAll(".modal").forEach(modal => {
	// Close buttons inside this modal
	modal.querySelectorAll("[data-close]").forEach(button => {
		button.addEventListener("click", () => closeModal(modal));
	});
	// Escape key
	modal.addEventListener("keydown", event => {
		if (event.key === "Escape") closeModal(modal);
	});
	// Click on the dark backdrop (but not on the box itself)
	modal.addEventListener("click", event => {
		if (event.target === modal) closeModal(modal);
	});
});
