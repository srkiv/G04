document.getElementById('treeLogo').addEventListener('click', function (e) {
    this.classList.toggle('is-bloomed');
});



const mzDropdown = document.querySelector(".mz-dropdown");
const mzDugmeLista = document.getElementById("mzDugmeLista");
const mzMeni = document.getElementById("mzMeni");
const mzHiddenInput = document.getElementById("mesnaZajednica");

if (mzDropdown && mzDugmeLista && mzMeni && mzHiddenInput) {
    mzDugmeLista.addEventListener("click", (e) => {
        e.stopPropagation();
        mzDropdown.classList.toggle("open");
    });

    mzMeni.addEventListener("click", (e) => {
        const link = e.target.closest("a[data-value]");
        if (!link) return;
        e.preventDefault();

        const tekst = link.textContent.trim();
        const vrednost = link.dataset.value;

        mzDugmeLista.textContent = tekst;
        mzHiddenInput.value = vrednost;
        mzHiddenInput.dispatchEvent(new Event("change", { bubbles: true }));

        mzDropdown.classList.remove("open");
    });

    document.addEventListener("click", (e) => {
        if (!mzDropdown.contains(e.target)) {
            mzDropdown.classList.remove("open");
        }
    });
}