$(document).ready(function() {
  let cart = [];

  // Initialize cart from localStorage
  function initCart() {
    cart = JSON.parse(localStorage.getItem('mobileCart')) || [];
  }

  // Save cart to localStorage
  function saveCart() {
    localStorage.setItem('mobileCart', JSON.stringify(cart));
  }

  // Initialize on page load
  initCart();

  // Product search functionality
  $('#product-search').on('input', function() {
    const query = $(this).val().trim().toLowerCase();
    $('.product-grid .card').each(function() {
      const name = $(this).data('name');
      $(this).toggle(name.indexOf(query) !== -1);
    });
  });

  // Buy Now button functionality
  $(document).on('click', '.buy-now', function(event) {
    event.preventDefault();
    const card = $(this).closest('.card');
    const productName = card.find('h3').text();
    const price = parseInt(card.data('price'));
    
    addToCart(productName, price);
    showToast(productName + ' added to cart!', 'success');
  });

  // Add to cart function
  function addToCart(name, price) {
    const existingItem = cart.find(item => item.name === name);
    if (existingItem) {
      existingItem.quantity += 1;
    } else {
      cart.push({ name: name, price: price, quantity: 1 });
    }
    saveCart();
  }

  // Display cart function
  function displayCart() {
    initCart();

    if (cart.length === 0) {
      $('#empty-cart').show();
      $('#cart-items').hide();
      return;
    }

    $('#empty-cart').hide();
    $('#cart-items').show();

    let cartHTML = '';
    let subtotal = 0;

    cart.forEach((item, index) => {
      const itemTotal = item.price * item.quantity;
      subtotal += itemTotal;
      cartHTML += '<tr>';
      cartHTML += '<td>' + item.name + '</td>';
      cartHTML += '<td>₹' + item.price.toLocaleString() + '</td>';
      cartHTML += '<td><input type="number" class="qty-input" value="' + item.quantity + '" min="1" data-index="' + index + '"></td>';
      cartHTML += '<td>₹' + itemTotal.toLocaleString() + '</td>';
      cartHTML += '<td><button class="btn-remove" data-index="' + index + '">Remove</button></td>';
      cartHTML += '</tr>';
    });

    $('#cart-body').html(cartHTML);

    const tax = Math.round(subtotal * 0.1);
    const total = subtotal + tax;

    $('#subtotal').text('₹' + subtotal.toLocaleString());
    $('#tax').text('₹' + tax.toLocaleString());
    $('#total').text('₹' + total.toLocaleString());
  }

  // Check if we're on cart page
  if ($('.cart-section').length > 0) {
    displayCart();
  }

  // Update quantity
  $(document).on('change', '.qty-input', function() {
    const index = $(this).data('index');
    const newQty = parseInt($(this).val());
    if (newQty > 0 && index < cart.length) {
      cart[index].quantity = newQty;
      saveCart();
      displayCart();
    }
  });

  // Remove item from cart
  $(document).on('click', '.btn-remove', function() {
    const index = $(this).data('index');
    if (index < cart.length) {
      cart.splice(index, 1);
      saveCart();
      displayCart();
    }
  });

  // Checkout button
  $(document).on('click', '.btn-checkout', function() {
    showToast('Thank you for your purchase! Order will be delivered soon.', 'success');
    cart = [];
    localStorage.removeItem('mobileCart');
    setTimeout(function() {
      window.location.href = 'index.html';
    }, 2000);
  });

  // Contact form submission
  $('#contact-form').on('submit', function(event) {
    event.preventDefault();
    const name = $.trim($(this).find('input[name="name"]').val());
    const email = $.trim($(this).find('input[name="email"]').val());
    const message = $.trim($(this).find('textarea[name="message"]').val());
    const formMessage = $('.form-message');

    if (!name || !email || !message) {
      formMessage.removeClass('success error info').addClass('error').text('Please complete all fields before sending.');
      return;
    }

    formMessage.removeClass('success error info').addClass('success').text('Thanks! Your message has been received. We will contact you soon.');
    $(this)[0].reset();
  });

  // Toast notification function
  function showToast(text, type) {
    let toast = $('<div class="toast"></div>');
    toast.addClass(type).text(text);
    $('body').append(toast);
    setTimeout(function() {
      toast.addClass('visible');
    }, 20);
    setTimeout(function() {
      toast.removeClass('visible');
      setTimeout(function() {
        toast.remove();
      }, 300);
    }, 3400);
  }
});

