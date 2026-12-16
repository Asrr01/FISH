@auth
    <div class="fish-user-label">
        <span class="fish-user-label__name">{{ auth()->user()->full_name }},</span>
        <span class="fish-user-label__role">{{ ucfirst(auth()->user()->role) }}</span>
    </div>
@endauth