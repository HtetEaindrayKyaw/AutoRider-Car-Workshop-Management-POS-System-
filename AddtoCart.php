<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - Add to Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Include Navbar -->
    <?php include('nav.php'); ?>

    <!-- POS Section -->
    <div class="container mx-auto py-10 px-6">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Point of Sale - Products</h2>

        <!-- POS Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- POS Card Template (Repeat for multiple products) -->
            <div class="bg-white shadow-lg rounded-lg p-5">
                <img src="https://via.placeholder.com/150" alt="Product Image" class="w-full h-40 object-cover rounded-md">
                <h3 class="text-xl font-semibold mt-3">Car Seat Cover</h3>
                <p class="text-gray-600 text-sm">Premium leather seat cover.</p>
                <span class="text-lg font-bold text-blue-600">$25.99</span>
                <button onclick="addToCart('Car Seat Cover', 25.99)" class="mt-4 bg-blue-500 text-white px-4 py-2 w-full rounded-md hover:bg-blue-700">Add to Cart</button>
            </div>

            <div class="bg-white shadow-lg rounded-lg p-5">
                <img src="https://via.placeholder.com/150" alt="Product Image" class="w-full h-40 object-cover rounded-md">
                <h3 class="text-xl font-semibold mt-3">Steering Wheel Cover</h3>
                <p class="text-gray-600 text-sm">Universal grip cover.</p>
                <span class="text-lg font-bold text-blue-600">$15.49</span>
                <button onclick="addToCart('Steering Wheel Cover', 15.49)" class="mt-4 bg-blue-500 text-white px-4 py-2 w-full rounded-md hover:bg-blue-700">Add to Cart</button>
            </div>

            <div class="bg-white shadow-lg rounded-lg p-5">
                <img src="https://via.placeholder.com/150" alt="Product Image" class="w-full h-40 object-cover rounded-md">
                <h3 class="text-xl font-semibold mt-3">Car Cleaning Kit</h3>
                <p class="text-gray-600 text-sm">Complete car cleaning solution.</p>
                <span class="text-lg font-bold text-blue-600">$18.99</span>
                <button onclick="addToCart('Car Cleaning Kit', 18.99)" class="mt-4 bg-blue-500 text-white px-4 py-2 w-full rounded-md hover:bg-blue-700">Add to Cart</button>
            </div>

            <div class="bg-white shadow-lg rounded-lg p-5">
                <img src="https://via.placeholder.com/150" alt="Product Image" class="w-full h-40 object-cover rounded-md">
                <h3 class="text-xl font-semibold mt-3">LED Headlights</h3>
                <p class="text-gray-600 text-sm">High-power LED bulbs.</p>
                <span class="text-lg font-bold text-blue-600">$45.99</span>
                <button onclick="addToCart('LED Headlights', 45.99)" class="mt-4 bg-blue-500 text-white px-4 py-2 w-full rounded-md hover:bg-blue-700">Add to Cart</button>
            </div>
        </div>
    </div>

    <!-- Cart Section -->
    <div class="container mx-auto mt-10 px-6">
        <h2 class="text-2xl font-bold text-gray-800">Shopping Cart</h2>
        <div id="cart" class="bg-white p-5 shadow-md rounded-lg mt-4">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th class="py-2">Item</th>
                        <th class="py-2">Price</th>
                        <th class="py-2">Quantity</th>
                        <th class="py-2">Total</th>
                        <th class="py-2">Action</th>
                    </tr>
                </thead>
                <tbody id="cart-items"></tbody>
            </table>
            <div class="mt-4 text-right">
                <p class="text-lg font-bold">Grand Total: $<span id="grandTotal">0.00</span></p>
                <button class="mt-3 bg-green-500 text-white px-6 py-2 rounded-md hover:bg-green-700">Checkout</button>
            </div>
        </div>
    </div>

    <!-- JavaScript for Add to Cart -->
    <script>
        let cart = [];

        function addToCart(name, price) {
            let existingItem = cart.find(item => item.name === name);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ name, price, quantity: 1 });
            }
            updateCart();
        }

        function removeFromCart(name) {
            cart = cart.filter(item => item.name !== name);
            updateCart();
        }

        function updateCart() {
            let cartTable = document.getElementById("cart-items");
            cartTable.innerHTML = "";
            let grandTotal = 0;

            cart.forEach(item => {
                let totalPrice = (item.price * item.quantity).toFixed(2);
                grandTotal += parseFloat(totalPrice);

                cartTable.innerHTML += `
                    <tr>
                        <td class="py-2">${item.name}</td>
                        <td class="py-2">$${item.price.toFixed(2)}</td>
                        <td class="py-2">
                            <button onclick="decreaseQty('${item.name}')" class="px-2 bg-gray-300">-</button>
                            ${item.quantity}
                            <button onclick="increaseQty('${item.name}')" class="px-2 bg-gray-300">+</button>
                        </td>
                        <td class="py-2">$${totalPrice}</td>
                        <td class="py-2"><button onclick="removeFromCart('${item.name}')" class="bg-red-500 text-white px-2 py-1 rounded-md">Remove</button></td>
                    </tr>
                `;
            });

            document.getElementById("grandTotal").innerText = grandTotal.toFixed(2);
        }

        function increaseQty(name) {
            let item = cart.find(item => item.name === name);
            if (item) {
                item.quantity++;
            }
            updateCart();
        }

        function decreaseQty(name) {
            let item = cart.find(item => item.name === name);
            if (item && item.quantity > 1) {
                item.quantity--;
            } else {
                removeFromCart(name);
            }
            updateCart();
        }
    </script>

</body>
</html>
