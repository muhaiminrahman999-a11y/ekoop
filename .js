document.addEventListener("DOMContentLoaded", () => {

  document.querySelectorAll(".product-card").forEach(card => {

    const minusBtn = card.querySelector(".minus");
    const plusBtn  = card.querySelector(".plus");
    const qtyText  = card.querySelector(".qty");
    const qtyInput = card.querySelector(".sendQty");

    let qty = 0;
alert("JS JALAN");

    plusBtn.addEventListener("click", () => {
      qty++;
      qtyText.textContent = qty;
      qtyInput.value = qty;
    });

    minusBtn.addEventListener("click", () => {
      if (qty > 0) {
        qty--;
        qtyText.textContent = qty;
        qtyInput.value = qty;
      }
    });

  });

});
