
<footer class="dashboard-footer">
    <div class="dashboard-footer-inner">
        <div class="dashboard-footer-brand">
            <span>&copy; {{ date('Y') }} UPT Penerangan Jalan Umum</span>
        </div>
        <div class="dashboard-footer-meta">
            <span>Dinas Perhubungan Kota Cirebon</span>
        </div>
    </div>
</footer>

<style>
    .dashboard-footer {
        background: rgba(15, 23, 42, 0.02);
        border-top: 1px solid rgba(148, 163, 184, 0.28);
        padding: 0.9rem 1.2rem;
        margin-top: 1.5rem;
    }

    .dashboard-footer-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        color: #475569;
        font-size: 0.82rem;
        line-height: 1.4;
    }

    .dashboard-footer-brand {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        flex-wrap: wrap;
        font-weight: 600;
    }

    .dashboard-footer-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.28rem 0.65rem;
        border-radius: 999px;
        background: rgba(27, 53, 116, 0.08);
        color: #1b3574;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.08em;
    }

    .dashboard-footer-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
        color: #64748b;
        font-weight: 500;
    }

    .dashboard-footer-separator {
        color: #94a3b8;
    }

    @media (max-width: 767.98px) {
        .dashboard-footer {
            padding: 0.85rem 0.9rem;
        }

        .dashboard-footer-inner {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
