require("./bootstrap");

import { createApp } from 'vue';
import axios from 'axios';
import ChatMessages from './components/ChatMessages.vue';
import ChatForm from './components/ChatForm.vue';

const app = createApp({
    data() {
        return {
            messages: [],
            chats: [],
        };
    },
    created() {
        this.fetchMessages();
        Echo.channel('chat').listen('MessageSentEvent', (e) => {
            if (e.ride.id === window.ride) {
                this.messages.push({
                    message: e.message.message,
                    user: e.user
                });
                this.chats.push({
                    message: e.message.message,
                    user: e.user
                });
            }
        });
    },
    methods: {
        fetchMessages() {
            const rideId = window.ride;
            const userId = window.passenger;
            axios.get(`/chat-messages/${rideId}/${userId}`).then(response => {
                this.messages = response.data;
            });
            axios.get(`/chat-details/${userId}`).then(response => {
                this.chats = response.data;
            });
        },
        addMessage(message) {
            this.messages.push(message);
            // this.chats.push(message);
            const userId = window.passenger;
            axios.post('/chat-messages', { ...message, userId }).then(response => {
                console.log(response.data);
                if (response.data.message1) {
                    this.chats.push(response.data.message1);
                }
                this.chats.push(response.data.message);
            });
        }
    }
});

app.component('chat-messages', ChatMessages);
app.component('chat-form', ChatForm);

app.mount('#ridesharing_app');