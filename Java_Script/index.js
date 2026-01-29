// JavaScript code for handling the login popup
document.addEventListener('DOMContentLoaded', () => {
  const loginButton = document.querySelector('.login_btn');
  const overlay = document.querySelector('#overlay');
  const loginPopup = document.querySelector('#login-popup');
  const closePopupButton = document.querySelector('.close_btn');

  loginButton.addEventListener('click', () => {
      overlay.style.display = 'block';
      loginPopup.style.display = 'block';
  });

  overlay.addEventListener('click', () => {
      overlay.style.display = 'none';
      loginPopup.style.display = 'none';
  });

  closePopupButton.addEventListener('click', () => {
      overlay.style.display = 'none';
      loginPopup.style.display = 'none';
  });

  // Loading animation for links
  const links = document.querySelectorAll('a');
  const loadingAnimation = document.getElementById('loading-animation');

  links.forEach(link => {
      link.addEventListener('click', event => {
          event.preventDefault();
          loadingAnimation.style.display = 'flex';
          setTimeout(() => {
              window.location.href = link.href;
          }, 500); // Adjust the delay as needed
      });
  });
});

// Navigation menu functionality
var navLinks = document.getElementById("navLinks");

function showMenu() {
  navLinks.style.right = "0";
}

function hideMenu() {
  navLinks.style.right = "-200px";
}

// Cart functionality
var cart = []; // Array to store cart items
var cartTotal = 0; // Variable to store total cart amount
var cartContainer = document.getElementById("cart");

// Function to ask for quantity and add item to cart
function askForQuantity(button) {
  const menuItem = button.parentElement;
  const itemName = menuItem.getAttribute('data-name');
  const itemPrice = parseFloat(menuItem.getAttribute('data-price'));
  
  // Prompt for quantity
  const quantity = prompt(`Enter quantity for ${itemName}:`);
  if (quantity && !isNaN(quantity) && quantity > 0) {
      addItemToCart(itemName, itemPrice, parseInt(quantity));
  }
}

// Function to add item to cart
function addItemToCart(name, price, quantity) {
  const cartItems = document.getElementById('cart-items');
  const totalElement = document.getElementById('cart-total');
  let total = parseFloat(totalElement.textContent);

  // Create new cart item
  const itemTotalPrice = (price * quantity).toFixed(2);
  const cartItem = document.createElement('div');
  cartItem.classList.add('cart-item');
  cartItem.innerHTML = `
      <p>${name} (x${quantity}) - $${itemTotalPrice} <button class="remove-item-btn" onclick="removeFromCart(this)">Remove</button></p>
  `;

  // Append new item to cart
  cartItems.appendChild(cartItem);

  // Update total price
  total += price * quantity;
  totalElement.textContent = total.toFixed(2);
}

// Function to remove item from cart
function removeFromCart(button) {
  const cartItem = button.parentElement.parentElement;
  const itemTotalPrice = parseFloat(cartItem.querySelector('p').textContent.split('- $')[1]);
  const totalElement = document.getElementById('cart-total');
  let total = parseFloat(totalElement.textContent);

  // Remove item from cart
  cartItem.remove();

  // Update total price
  total -= itemTotalPrice;
  totalElement.textContent = total.toFixed(2);
}

// Function to update cart display
function updateCart() {
  var cartItemsContainer = document.getElementById("cart-items");
  cartItemsContainer.innerHTML = ""; // Clear previous items

  cartTotal = 0; // Reset total amount

  cart.forEach(function (item, index) {
      var cartItem = document.createElement("div");
      cartItem.classList.add("cart-item");
      cartItem.innerHTML = `
          <p>${item.name} - Quantity: ${item.quantity}</p>
          <p>$${item.price.toFixed(2)}</p>
          <button class="remove-item-btn" onclick="removeCartItem(${index})">Remove</button>
      `;
      cartItemsContainer.appendChild(cartItem);

      cartTotal += item.price;
  });

  // Update total amount in cart
  var cartTotalElement = document.getElementById("cart-total");
  cartTotalElement.textContent = cartTotal.toFixed(2);

  // Show order button if cart has items
  var orderButton = document.getElementById("order-btn");
  if (cart.length > 0) {
      orderButton.style.display = "block";
  } else {
      orderButton.style.display = "none";
  }
}

// Function to toggle cart visibility
function toggleCart() {
  cartContainer.classList.toggle("show");
}

// Function to place the order
function placeOrder() {
  const nameInput = document.getElementById('customer-name');
  const name = nameInput.value.trim();
  if (name === '') {
      alert('Please enter your name.');
      return;
  }

  const cartItems = document.querySelectorAll('#cart-items .cart-item');
  if (cartItems.length === 0) {
      alert('Your cart is empty.');
      return;
  }

  const items = [];
  let totalPrice = 0;

  cartItems.forEach(cartItem => {
      const itemText = cartItem.querySelector('p').textContent;
      const [itemName, itemDetails] = itemText.split(' (x');
      const [quantity, itemTotalPrice] = itemDetails.split(') - $');
      items.push({ itemName, quantity: parseInt(quantity), totalPrice: parseFloat(itemTotalPrice) });
      totalPrice += parseFloat(itemTotalPrice);
  });

  // Prepare data to send
  const data = {
      name: name,
      items: items,
      totalPrice: totalPrice
  };

  fetch('./PHP/order.php', {
      method: 'POST',
      headers: {
          'Content-Type': 'application/json'
      },
      body: JSON.stringify(data)
  })
  .then(response => response.json())
  .then(result => {
      if (result.success) {
          alert('Order placed successfully.');
          // Optionally clear cart and hide cart
          document.getElementById('cart-items').innerHTML = '';
          document.getElementById('cart-total').textContent = '0.00';
          nameInput.value = '';
          toggleCart();
      } else {
          alert('Failed to place order.');
      }
  })
  .catch(error => {
      console.error('Error:', error);
      alert('Error placing order.');
  });
}

// Function to remove an item from the cart
function removeCartItem(index) {
  cart.splice(index, 1); // Remove item from cart array
  updateCart(); // Update cart display
}
