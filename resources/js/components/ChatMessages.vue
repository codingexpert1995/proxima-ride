<template>
    <ul class="chat" v-if="messages.length > 0">
        <li class="left clearfix" v-for="message in messages" :key="message.id">
            <div v-if="message.redirect == '0'">
                <div class="chat-body clearfix" :class="message.user.id == logged_in_user_id ? 'flex justify-end' : ''">
                    <div>
                        <div class="header">
                            <p class="text-xs font-semibold mb-1"
                                :class="message.user.id == logged_in_user_id ? 'text-right' : 'text-left'">{{
                                message.user.first_name }}</p>
                        </div>
                        <p class="bg-blue-100 p-2 rounded-md border-gray-200 w-fit whitespace-pre-wrap">
                            {{ message.message }}
                        </p>

                    </div>

                </div>
            </div>
            <div v-else>
                <div class="chat-body clearfix flex justify-center">
                    <div>
                        <a :href="`/${current_lang ?? 'en'}/ride/${message.ride_detail.departure}/to/${message.ride_detail.destination}/${message.ride_id}`">
                            <p class="bg-blue-100 p-2 rounded-md border-gray-200 w-fit whitespace-pre-wrap">
                                {{ message.ride_detail.departure }} to {{ message.ride_detail.destination }} {{ formatDateTime(message.ride_detail.date, message.ride_detail.time) }}
                            </p>
                        </a>
                    </div>

                </div>
            </div>
        </li>
    </ul>
    <ul class="chat" v-else>
        <span v-html="empty_chat_placeholder">

    </span></ul>
</template>

<script>
export default {
    props: ['messages', 'logged_in_user_id','empty_chat_placeholder', 'current_lang'],
    methods: {
        formatDateTime(date, time) {
            if (!date || !time) return '';
            const datetime = new Date(`${date}T${time}`);
            const datePart = datetime.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: '2-digit',
            });
            const timePart = datetime.toLocaleTimeString('en-US', {
                hour: '2-digit',
                minute: '2-digit',
                hour12: true,
            });
            return `${datePart} at ${timePart}`;
        }
    }
};
</script>
