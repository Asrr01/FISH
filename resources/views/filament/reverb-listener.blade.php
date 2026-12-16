@vite('resources/js/app.js')

<script>
    (function registerFishReverbListener() {
        if (window.__fishTicketsListenerBound) return;

        function tryBind() {
            if (!window.Echo) {
                setTimeout(tryBind, 300);
                return;
            }

            window.__fishTicketsListenerBound = true;

            window.Echo.channel('tickets').listen('TicketEscalated', (e) => {
                // 1. Pop up native Filament toast notification with a "View Ticket" button
                if (window.FilamentNotification) {
                    const notif = new window.FilamentNotification()
                        .title(`New Ticket: ${e.tracking_code} (${e.asset_tag})`)
                        .body(`${e.location ? e.location + ' — ' : ''}${e.reported_issue}`);

                    if (e.priority === 'critical') {
                        notif.danger().persistent();
                    } else {
                        notif.warning().seconds(10);
                    }

                    if (window.FilamentNotificationAction) {
                        notif.actions([
                            new window.FilamentNotificationAction('view')
                                .label('View Ticket')
                                .button()
                                .url(`/admin/tickets/${e.id}`),
                        ]);
                    }

                    notif.send();
                }

                // 2. Refresh Dashboard stats & Tickets table live via Livewire
                if (window.Livewire) {
                    window.Livewire.dispatch('ticket-escalated');
                }
            });
        }

        tryBind();
    })();
</script>