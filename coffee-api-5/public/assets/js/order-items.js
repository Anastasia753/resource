document.addEventListener('DOMContentLoaded', () => {
    let index = 0;

    // загрузка товаров
    async function fetchProducts() {
        try {
            const res = await fetch('https://coffee-api-5/api/products')
            const data = await res.json()

            return data
        } catch (error) {
            console.log('error: ', error)
            return []
        }
    }

    // обновление списка товаров
    async function updateAllSelects(products) {
        document.querySelectorAll('.product-select').forEach(select => {
            const selectedId = select.value
            select.innerHTML = ''

            products.forEach(p => {
                const option = document.createElement('option')
                option.value = p.id
                option.textContent = p.name
                option.dataset.product = JSON.stringify(p)
                select.appendChild(option)
            })

            if (products.find(p => p.id == selectedId)) {
                select.value = selectedId
            }
        })
    }

    // добавление товара в список заказа
    async function addItem(product = null, count = 1, discount = 0) {
        const products = await fetchProducts()
        await updateAllSelects(products)

        const template = document.getElementById('itemsTemplate').content.cloneNode(true)
        const item = template.querySelector('.item')

        const select = item.querySelector('.product-select')
        const productIdInput = item.querySelector('.product-id')
        const countInput = item.querySelector('.count')
        const discountInput = item.querySelector('.discount')

        productIdInput.name = `items[${index}][product_id]`
        countInput.name = `items[${index}][count]`
        discountInput.name = `items[${index}][discount]`

        if (!window.canEditItems) {
            select.disabled = true
            countInput.disabled = true
            discountInput.disabled = true
        }

        select.innerHTML = ''
        products.forEach(p => {
            const option = document.createElement('option')
            option.value = p.id
            option.textContent = p.name
            option.dataset.product = JSON.stringify(p)
            select.appendChild(option)
        })

        if (product) {
            select.value = product.id
            fillProduct(item, product, count, discount)
        } else if (products.length > 0) {
            select.value = products[0].id
            fillProduct(item, products[0], count, discount)
        } else {
            fillProduct(item, {id: '', name: 'Нет товаров', units: '-', price: 0, image: null})
        }

        select.addEventListener('change', () => {
            const selected = JSON.parse(select.selectedOptions[0].dataset.product)
            fillProduct(item, selected)
        })

        document.getElementById('items').appendChild(item)
        index++;
    }

    // карточка товара
    function fillProduct(item, product, count = 1, discount = 0) {
        if (!product) return

        item.querySelector('.product-name').innerText = product.name
        item.querySelector('.units').innerText = `Ед. изм: ${product.units ?? '-'}`
        item.querySelector('.price').innerText = product.price ?? 0
        item.querySelector('.product-image').src = product.image ? `/assets/${product.image}` : '/assets/images/Заглушка.png'
        item.querySelector('.product-id').value = product.id

        const countInput = item.querySelector('.count')
        const discountInput = item.querySelector('.discount')
        countInput.value = count
        discountInput.value = discount

        recalculate(item)

        if (window.canEditItems) {
            countInput.addEventListener('input', () => recalculate(item))
            discountInput.addEventListener('input', () => recalculate(item))
        }
    }

    // перерасчет итоговой стоимости товара в заказе
    function recalculate(item) {
        const price= parseFloat(item.querySelector('.price').innerText) || 0
        const count= parseFloat(item.querySelector('.count').value) || 0
        const discount= parseFloat(item.querySelector('.discount').value) || 0

        const sum = (price - (price * discount / 100)) * count
        item.querySelector('.sum').innerText = sum.toFixed(2)
    }

    // добавление товаров в заказ
    if (window.orderItems && window.orderItems.length > 0) {
        window.orderItems.forEach(oi => {
            if (oi.product) addItem(oi.product, oi.count, oi.discount)
        })
    }

    // добавление карточки в список товаров
    const addBtn = document.getElementById('addItem')
    if (addBtn) {
        addBtn.addEventListener('click', async () => {
            await addItem()
        })
    }

    // обновление списка товаров в промежутке 5 секунд
    setInterval(async () => {
        const res = await fetch('https://coffee-api-5/api/products')
        const newProduct = await res.json()

        if (newProduct.length !== products.length) {
            products = newProduct

            document.querySelectorAll('.product-select').forEach(select => {
                const selected = select.value
                select.innerHTML = ''

                products.forEach(p => {
                    const option = document.createElement('option')
                    option.value = p.id
                    option.textContent = p.name
                    option.dataset.prodict = JSON.stringify(p)
                    select.appendChild(option)
                })

                select.value = selected
            })
        }
    }, 5000)
})
