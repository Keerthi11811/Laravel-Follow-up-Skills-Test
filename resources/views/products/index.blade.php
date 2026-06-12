<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Product Inventory Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0" id="form-title">Add New Product</h4>
                    </div>
                    <div class="card-body">
                        <form id="productForm">
                            <input type="hidden" id="product_id" name="id">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="product_name" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Quantity in Stock</label>
                                    <input type="number" class="form-control" id="quantity" min="0" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Price per Item ($)</label>
                                    <input type="number" step="0.01" class="form-control" id="price" min="0" required>
                                </div>
                            </div>
                            <div class="mt-3 text-end">
                                <button type="button" class="btn btn-secondary d-none" id="cancelEditBtn">Cancel</button>
                                <button type="submit" class="btn btn-success" id="submitBtn">Save Product</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Product Name</th>
                                    <th>Quantity in Stock</th>
                                    <th>Price per Item</th>
                                    <th>Datetime Submitted</th>
                                    <th>Total Value</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="productTableBody"></tbody>
                            <tfoot class="table-light fw-bold" id="productTableFoot"></tfoot>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('productForm');
            const tableBody = document.getElementById('productTableBody');
            const tableFoot = document.getElementById('productTableFoot');
            const cancelEditBtn = document.getElementById('cancelEditBtn');
            const formTitle = document.getElementById('form-title');
            let allProducts = [];

            const loadData = async () => {
                const res = await fetch("{{ route('products.data') }}");
                allProducts = await res.json();
                renderTable();
            };

            const renderTable = () => {
                tableBody.innerHTML = '';
                let grandTotal = 0;

                if (allProducts.length === 0) {
                    tableBody.innerHTML = `<tr><td colspan="6" class="text-center text-muted">No products submitted yet.</td></tr>`;
                    tableFoot.innerHTML = '';
                    return;
                }

                allProducts.forEach(p => {
                    const totalValue = p.quantity * p.price;
                    grandTotal += totalValue;

                    tableBody.innerHTML += `
                        <tr>
                            <td>${p.product_name}</td>
                            <td>${p.quantity}</td>
                            <td>$${p.price.toFixed(2)}</td>
                            <td>${p.created_at}</td>
                            <td>$${totalValue.toFixed(2)}</td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-btn" data-id="${p.id}">Edit</button>
                            </td>
                        </tr>
                    `;
                });

                tableFoot.innerHTML = `
                    <tr class="fw-bold">
                        <td colspan="4" class="text-end">Grand Total:</td>
                        <td colspan="2">$${grandTotal.toFixed(2)}</td>
                    </tr>
                `;
            };

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const payload = {
                    id: document.getElementById('product_id').value,
                    product_name: document.getElementById('product_name').value,
                    quantity: document.getElementById('quantity').value,
                    price: document.getElementById('price').value,
                };

                const res = await fetch("{{ route('products.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(payload)
                });

                if (res.ok) {
                    form.reset();
                    resetFormState();
                    loadData();
                }
            });

            tableBody.addEventListener('click', (e) => {
                if (e.target.classList.contains('edit-btn')) {
                    const id = e.target.dataset.id;
                    const product = allProducts.find(p => p.id === id);
                    if (product) {
                        document.getElementById('product_id').value = product.id;
                        document.getElementById('product_name').value = product.product_name;
                        document.getElementById('quantity').value = product.quantity;
                        document.getElementById('price').value = product.price;
                        formTitle.textContent = "Edit Product";
                        cancelEditBtn.classList.remove('d-none');
                    }
                }
            });

            const resetFormState = () => {
                document.getElementById('product_id').value = '';
                formTitle.textContent = "Add New Product";
                cancelEditBtn.classList.add('d-none');
            };

            cancelEditBtn.addEventListener('click', () => {
                form.reset();
                resetFormState();
            });

            loadData();
        });
    </script>
</body>
</html>