document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.getElementById('attributesWrapper')
    let index = wrapper ? wrapper.querySelectorAll('.attribute-row').length || 1 : 0

    if (!wrapper) return

    // функция для обновления списка атрибутов
    function updateAttributeSelects() {
        const selects = wrapper.querySelectorAll('.attribute-select')
        const selectedValue = Array.from(selects).map(s => s.value)

        selects.forEach(select => {
            const currentValue = select.value
            Array.from(select.options).forEach(option => {
                option.disabled = selectedValue.includes(option.value) && option.value !== currentValue
            })
        })
    }

    updateAttributeSelects()

    // обновление списка атрибутов
    wrapper.addEventListener('change', function (e) {
        if (e.target.classList.contains('attribute-select')) {
            updateAttributeSelects()
        }
    })

    // добавление формы атрибутов на страницу
    const btn = document.getElementById('addAttribute')
    if (btn) {
        btn.addEventListener('click', () => {
            const html = `
            <div class="attribute-row">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Атрибут</label>
                        <select name="attributes[${index}][id]" class="form-select attribute-select">
                            ${window.availableAttributesOptions}
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Значение</label>
                        <input type="text" name="attributes[${index}][value]" class="form-control">
                    </div>
                </div>
            </div>
            `;

            wrapper.insertAdjacentHTML('beforeend', html)
            updateAttributeSelects()
            index++;
        })
    }
})
