<x-mail::message>
# Welcome aboard, {{ $registration->first_name }}! 🎉  

Great news – your registration for {{ $event->title }} is confirmed! We're thrilled to have you join us on 
{{ $event->full_start_date }}{{ $event->venue ? ' at ' . $event->venue : '' }}.  

We look forward to seeing you!  

---

✨ **Get ready for:**  
✅ Inspiring sessions with top speakers  
✅ Hands-on activities and workshops  
✅ Incredible networking opportunities  

---

📌 **Your Ticket Details**  
🎟 **Event:** {{ $event->title }}  
📅 **Date:** {{ $event->formatted_start_date }}  
🕑 **Time:** {{ $event->start_time }}  
📍 **Venue:** {{ $event->venue ?? 'TBA' }}  
<!-- 🎫 **Ticket Type:** [Ticket Type] -->

<x-mail::button :url="$url">
View Event Details
</x-mail::button>

If you have any questions, feel free to contact us.  

Thanks,  
**{{ config('app.name') }}**  
</x-mail::message>