const minPriceInput = document.querySelector('#min_price');
const maxPriceInput = document.querySelector('#max_price');
const minPriceLabel = document.querySelector('#min_price_label');
const maxPriceLabel = document.querySelector('#max_price_label');

function validatePrice() {
    if (parseInt(minPriceInput.value) > parseInt(maxPriceInput.value)) {
        minPriceInput.value = maxPriceInput.value;
    }
    minPriceLabel.textContent = minPriceInput.value;
    maxPriceLabel.textContent = maxPriceInput.value;
}
validatePrice(); 
