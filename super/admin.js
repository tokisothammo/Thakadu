function addProduct() {
  const name = document.getElementById("productName").value;
  const category = document.getElementById("productCategory").value;
  const price = parseFloat(document.getElementById("productPrice").value);
  const stock = parseInt(document.getElementById("productStock").value);
  const image = document.getElementById("productImage").value;

  if (!name || !category || isNaN(price) || isNaN(stock) || !image) {
    alert("Please fill in all fields correctly.");
    return;
  }

  products.push({ name, category, price, stock, image });
  saveProducts();
  renderProducts("adminProducts");

  // Clear form
  document.getElementById("productName").value = "";
  document.getElementById("productCategory").value = "";
  document.getElementById("productPrice").value = "";
  document.getElementById("productStock").value = "";
  document.getElementById("productImage").value = "";
}

function deleteProduct(index) {
  if (confirm("Are you sure you want to delete this product?")) {
    products.splice(index, 1);
    saveProducts();
    renderProducts("adminProducts");
  }
}

if (document.getElementById("adminProducts")) {
  renderProducts("adminProducts");
}
