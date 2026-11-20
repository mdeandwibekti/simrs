@if (session()->has('impersonator_id'))
<style>
    #simrs-impersonation-banner {
        position: fixed !important;
        top: 90px !important;
        right: 20px !important;
        left: auto !important;
        bottom: auto !important;
        z-index: 999999 !important;

        display: flex;
        align-items: center;
        gap: 9px;

        padding: 9px 12px;
        background: #173f43;
        color: white;
        border: 1px solid #2dd4bf;
        border-radius: 11px;

        box-shadow: 0 4px 15px rgba(0,0,0,.14);
        font-family: Arial, sans-serif;
        max-width: 310px;
    }

    #simrs-impersonation-banner .simrs-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(45,212,191,.15);
        border-radius: 8px;
        font-size: 15px;
    }

    #simrs-impersonation-banner .simrs-info {
        min-width: 0;
        flex: 1;
    }

    #simrs-impersonation-banner .simrs-title {
        font-size: 10px;
        font-weight: 700;
        color: #5eead4;
        margin-bottom: 3px;
        letter-spacing: .3px;
    }

    #simrs-impersonation-banner .simrs-user {
        font-size: 11px;
        color: #e5e7eb;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 125px;
    }

    #simrs-impersonation-banner .simrs-return {
        padding: 8px 10px;
        background: #0d9488;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        transition: background .2s;
    }

    #simrs-impersonation-banner .simrs-return:hover {
        background: #0f766e;
    }

    @media (max-width: 480px) {
        #simrs-impersonation-banner {
            top: 12px !important;
            right: 12px !important;
            max-width: calc(100vw - 24px);
        }
    }
</style>

<div id="simrs-impersonation-banner">
    <div class="simrs-icon">👤</div>

    <div class="simrs-info">
        <div class="simrs-title">MODE ADMIN</div>
        <div class="simrs-user">
            {{ auth()->user()->name }}
        </div>
    </div>

    <form method="POST" action="{{ route('admin.impersonate.stop') }}">
        @csrf
        <button
            type="submit"
            class="simrs-return"
            onclick="return confirm('Kembali ke akun Administrator?')">
            ← Kembali
        </button>
    </form>
</div>
@endif
