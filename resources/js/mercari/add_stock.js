const { createApp } = require("vue");

if (document.getElementById("contents")) {
    const stockData = window.initialStockData || 0;

    createApp({
        data() {
            return {
                stockData: stockData,
                addStock: "",
            };
        },
        computed: {
            sum() {
                return this.stockData + Number(this.addStock || 0);
            },
        },
    }).mount("#contents");
}
