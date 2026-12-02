const frame = document.getElementById('preview-frame');
const colorRadios = document.querySelectorAll('input[name="color_mode"]');
const laminationSelect = document.getElementById('lamination');

// Color / B&W toggle
colorRadios.forEach((radio) => {
    radio.addEventListener('change', () => {
        frame.classList.toggle('grayscale', radio.value === 'bw' && radio.checked);
    });
});

// Lamination overlay
laminationSelect.addEventListener('change', () => {
    frame.classList.remove('lamination-gloss', 'lamination-matte');

    if (laminationSelect.value === 'glossy') {
        frame.classList.add('lamination-gloss');
    } else if (laminationSelect.value === 'matte') {
        frame.classList.add('lamination-matte');
    }
});
