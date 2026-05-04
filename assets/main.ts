import 'bootstrap/dist/js/bootstrap.bundle';
import "./main.scss";
import Slider from "./scripts/Slider";

if (window.fslightbox) {
  import("fslightbox");
}

Slider.init();

const orderModal = document.getElementById('orderModal') as HTMLElement;
orderModal.addEventListener('show.bs.modal', (event: Event) => {
  const customEvent = event as unknown as { relatedTarget?: HTMLElement };
  const button = customEvent.relatedTarget;
  if (!button) return;

  const name = button.getAttribute('data-product-name') ?? '';
  const price = button.getAttribute('data-product-price') ?? '';
  const image = button.getAttribute('data-product-image') ?? '';
  const link = button.getAttribute('data-product-link') ?? '';

  const nameElement = orderModal.querySelector('.product-name') as HTMLElement | null;
  const priceElement = orderModal.querySelector('.product-price') as HTMLElement | null;
  const imageElement = orderModal.querySelector('.product-image') as HTMLImageElement | null;

  if (nameElement) nameElement.textContent = name;
  if (priceElement) priceElement.innerHTML = price;
  if (imageElement) {
    imageElement.src = image;
    imageElement.alt = name;
  }

  const form = orderModal.querySelector('form.wpcf7-form') as HTMLFormElement | null;
  if (form) {
    const inputName = form.querySelector<HTMLInputElement>('input[name="product-name"]');
    const inputLink = form.querySelector<HTMLInputElement>('input[name="product-link"]');

    if (inputName) inputName.value = name;
    if (inputLink) inputLink.value = link;
  }
});