const cart = new Map();
const currency = new Intl.NumberFormat('en-US', {
  style: 'currency',
  currency: 'USD',
  maximumFractionDigits: 0,
});

const cartPanel = document.querySelector('[data-cart-panel]');
const cartOverlay = document.querySelector('[data-cart-overlay]');
const cartItems = document.querySelector('[data-cart-items]');
const cartCount = document.querySelector('[data-cart-count]');
const cartTotal = document.querySelector('[data-cart-total]');
const emptyMessage = document.querySelector('[data-cart-empty]');

function openCart() {
  cartPanel.classList.add('is-open');
  cartOverlay.classList.add('is-open');
  cartPanel.setAttribute('aria-hidden', 'false');
}

function closeCart() {
  cartPanel.classList.remove('is-open');
  cartOverlay.classList.remove('is-open');
  cartPanel.setAttribute('aria-hidden', 'true');
}

function addToCart(name, price) {
  const currentItem = cart.get(name) || { name, price: Number(price), quantity: 0 };
  currentItem.quantity += 1;
  cart.set(name, currentItem);
  renderCart();
  openCart();
}

function changeQuantity(name, amount) {
  const item = cart.get(name);
  if (!item) return;

  item.quantity += amount;

  if (item.quantity <= 0) {
    cart.delete(name);
  } else {
    cart.set(name, item);
  }

  renderCart();
}

function createCartItem(item) {
  const row = document.createElement('article');
  row.className = 'cart-item';

  const details = document.createElement('div');
  const name = document.createElement('p');
  const meta = document.createElement('p');

  name.className = 'cart-item__name';
  name.textContent = item.name;
  meta.className = 'cart-item__meta';
  meta.textContent = currency.format(item.price) + ' x ' + item.quantity;

  details.append(name, meta);

  const actions = document.createElement('div');
  const decrease = document.createElement('button');
  const quantity = document.createElement('span');
  const increase = document.createElement('button');

  actions.className = 'cart-item__actions';
  decrease.type = 'button';
  decrease.textContent = '-';
  decrease.dataset.decrease = item.name;
  decrease.setAttribute('aria-label', 'Remove one ' + item.name);

  quantity.textContent = item.quantity;

  increase.type = 'button';
  increase.textContent = '+';
  increase.dataset.increase = item.name;
  increase.setAttribute('aria-label', 'Add one ' + item.name);

  actions.append(decrease, quantity, increase);
  row.append(details, actions);

  return row;
}

function renderCart() {
  cartItems.innerHTML = '';

  let totalItems = 0;
  let totalPrice = 0;

  cart.forEach((item) => {
    totalItems += item.quantity;
    totalPrice += item.price * item.quantity;
    cartItems.append(createCartItem(item));
  });

  cartCount.textContent = totalItems;
  cartTotal.textContent = currency.format(totalPrice);
  emptyMessage.hidden = cart.size > 0;
}

document.querySelectorAll('[data-add-to-cart]').forEach((button) => {
  button.addEventListener('click', () => {
    addToCart(button.dataset.name, button.dataset.price);
  });
});

document.querySelector('[data-open-cart]').addEventListener('click', openCart);
document.querySelector('[data-close-cart]').addEventListener('click', closeCart);
cartOverlay.addEventListener('click', closeCart);

cartItems.addEventListener('click', (event) => {
  const decrease = event.target.closest('[data-decrease]');
  const increase = event.target.closest('[data-increase]');

  if (decrease) changeQuantity(decrease.dataset.decrease, -1);
  if (increase) changeQuantity(increase.dataset.increase, 1);
});

document.querySelector('[data-checkout]').addEventListener('click', () => {
  if (cart.size === 0) {
    alert('Your cart is empty.');
    return;
  }

  alert('Thank you. Your flower order has been prepared.');
  cart.clear();
  renderCart();
  closeCart();
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') closeCart();
});

renderCart();
