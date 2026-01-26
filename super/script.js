let products = JSON.parse(localStorage.getItem("products")) || [
  {
    name: "Apple",
    category: "fruits",
    price: 1.20,
    stock: 34,
    image: "super/img/apple.jpg"
  },
  {
    name: "Banana",
    category: "fruits",
    price: 0.80,
    stock: 50,
    image: "super/img/apple.jpg"
  },
    {
    name: "Apple",
    category: "fruits",
    price: 1.20,
    stock: 34,
    image: "super/img/apple.jpg"
  },
  {
    name: "Banana",
    category: "fruits",
    price: 0.80,
    stock: 50,
    image: "super/img/apple.jpg"
  }
];

function saveProducts() {
  localStorage.setItem("products", JSON.stringify(products));
}

function renderProducts(productListId = "products") {
  const productList = document.getElementById(productListId);
  if (!productList) return;

  const selectedCategory = document.getElementById("category")?.value || "";
  const searchText = document.getElementById("search")?.value.toLowerCase() || "";

  const filtered = products.filter(product => {
    const matchCategory = !selectedCategory || product.category === selectedCategory;
    const matchSearch = product.name.toLowerCase().includes(searchText);
    return matchCategory && matchSearch;
  });

  productList.innerHTML = "";

  if (filtered.length === 0) {
    const noResults = document.getElementById("noResults");
    if (noResults) noResults.style.display = "block";
  } else {
    if (document.getElementById("noResults")) document.getElementById("noResults").style.display = "none";
    filtered.forEach((product, index) => {
      const productDiv = document.createElement("div");
      productDiv.className = "product";
      productDiv.innerHTML = `
        <img src="${product.image}" alt="${product.name}" />
        <h4>${product.name}</h4>
        <p>${product.category}</p>
        <p class="price">$${product.price.toFixed(2)}</p>
        <p class="stock">Stock: ${product.stock}</p>
        ${productListId === "adminProducts" ? `<button onclick="deleteProduct(${index})">Delete</button>` : ""}
      `;
      productList.appendChild(productDiv);
    });
  }
}

if (document.getElementById("products")) {
  document.getElementById("category").addEventListener("change", () => renderProducts());
  document.getElementById("search").addEventListener("input", () => renderProducts());
  renderProducts();
}
