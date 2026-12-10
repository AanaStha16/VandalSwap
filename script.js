const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");

if (searchInput && categoryFilter) {

    function filterProducts() {

        const search = searchInput.value.toLowerCase();
        const category = categoryFilter.value;
        const products = document.querySelectorAll(".product");

        let count = 0;

        products.forEach(function(product) {

            const text = product.textContent.toLowerCase();
            const productCategory = product.dataset.category;

            if (
                text.includes(search) &&
                (category === "All" || category === productCategory)
            ) {
                product.hidden = false;
                count++;
            } else {
                product.hidden = true;
            }

        });

        const noResults = document.getElementById("noResults");

        noResults.hidden = count > 0;

        if (products.length === 0) {
            noResults.textContent = "No products posted yet. Add your first item!";
        } else {
            noResults.textContent = "No matching products found.";
        }
    }

    searchInput.addEventListener("input", filterProducts);
    categoryFilter.addEventListener("change", filterProducts);

    filterProducts();
}

function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);

    if (input.type === "password") {
        input.type = "text";
        button.textContent = "Hide Password";
    } else {
        input.type = "password";
        button.textContent = "Show Password";
    }
}
