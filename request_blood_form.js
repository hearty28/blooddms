const stockData = <?php= json_encode($stockData) ?>;

const recipientSelect = document.getElementById('recipient_id');
const bloodTypeSelect = document.getElementById('blood_type');
const quantitySelect = document.getElementById('blood_stock_id');

recipientSelect.addEventListener('change', updateBloodTypes);
bloodTypeSelect.addEventListener('change', updateQuantities);

function updateBloodTypes() {
    bloodTypeSelect.innerHTML = '<option value="">-- Select Blood Type --</option>';
    quantitySelect.innerHTML = '<option value="">-- Select Quantity --</option>';

    const hospitalId = recipientSelect.value;
    if (stockData[hospitalId]) {
        const types = Object.keys(stockData[hospitalId]);
        types.forEach(type => {
            const opt = document.createElement('option');
            opt.value = type;
            opt.textContent = type;
            bloodTypeSelect.appendChild(opt);
        });
    }
}

function updateQuantities() {
    quantitySelect.innerHTML = '<option value="">-- Select Quantity --</option>';

    const hospitalId = recipientSelect.value;
    const type = bloodTypeSelect.value;

    if (hospitalId && type && stockData[hospitalId] && stockData[hospitalId][type]) {
        const entries = stockData[hospitalId][type];
        entries.forEach(entry => {
            const opt = document.createElement('option');
            opt.value = entry.id;
            opt.textContent = `${entry.quantity} ml`;
            quantitySelect.appendChild(opt);
        });
    } else {
        const opt = document.createElement('option');
        opt.disabled = true;
        opt.textContent = 'No stock available';
        quantitySelect.appendChild(opt);
    }
}