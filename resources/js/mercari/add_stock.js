if (document.getElementById('contents')) {
    new Vue({
        el: "#contents",
        data: {
            stockData: window.initialStockData || 0,
            addStock: ''
        },
        computed: {
            sum() {
                return this.stockData + Number(this.addStock || 0);
            }
        }
    });
}
