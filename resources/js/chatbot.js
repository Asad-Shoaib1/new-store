export default function chatbot() {
    return {
        open: false,
        message: '',
        questions: ['How do I order?', 'Cash on delivery?', 'Delivery help', 'Returns', 'Track my order'],
        messages: [{ user: false, text: "Hi! I'm Velli, your shopping helper. Ask me about ordering, payment or delivery. For anything personal, our team can help on WhatsApp." }],
        send(question) {
            const text = (question || this.message).trim().slice(0, 500);
            if (!text) return;
            this.messages.push({ user: true, text });
            this.message = '';
            this.messages.push({ user: false, text: this.answer(text.toLowerCase()) });
            this.$nextTick(() => { this.$refs.messages.scrollTop = this.$refs.messages.scrollHeight; });
        },
        answer(text) {
            if (/track|status|where.*order/.test(text)) return 'For an order update, contact our team on WhatsApp with your order number. I cannot access order records here.';
            if (/cash|cod|payment|pay/.test(text)) return 'Cash on Delivery is available at checkout. Choose your payment option before placing your order.';
            if (/delivery|shipping|ship|arrive/.test(text)) return 'We offer nationwide shipping in Pakistan. For delivery times and charges for your city, please ask our team on WhatsApp.';
            if (/return|refund|exchange/.test(text)) return 'Our team can confirm return and exchange eligibility. Contact them on WhatsApp with your order number and the item details.';
            if (/order|buy|cart|purchase/.test(text)) return 'Open a product, choose your quantity and tap Add to Cart. Then open your cart and proceed to checkout to enter your delivery details.';
            if (/product|stock|size|bag|dress|accessor/.test(text)) return 'Browse our categories and open a product to see its price, description and stock. For sizing or specific product advice, contact our team on WhatsApp.';
            if (/^(hi|hello|hey|salam|assalam)/.test(text)) return 'Hello! Happy to help. What would you like to know about shopping at Vellora?';
            if (/thank/.test(text)) return 'You are welcome! Happy shopping.';
            return 'I can help with ordering, Cash on Delivery and general shopping questions. For this question, please use the WhatsApp link below to speak with our team.';
        },
    };
}
