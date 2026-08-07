function isMobileDevice() {
    return /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
}

function openWhatsApp(url) {
    if (isMobileDevice()) {
        window.location.href = url;

        return;
    }

    window.open(url, '_blank', 'noopener,noreferrer');
}

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

function updateShareCount(donationId, count) {
    document.querySelectorAll(`[data-donation-id="${donationId}"] [data-share-count]`).forEach((badge) => {
        badge.textContent = String(count);
    });

    document.querySelectorAll(`[data-donation-share-count="${donationId}"]`).forEach((badge) => {
        badge.textContent = String(count);
    });
}

async function recordWhatsappShare(button) {
    const url = button.dataset.shareCountUrl;

    if (!url) {
        return;
    }

    try {
        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': csrfToken(),
                Accept: 'application/json',
            },
        });

        if (!response.ok) {
            return;
        }

        const data = await response.json();
        updateShareCount(button.dataset.donationId, data.count);
    } catch {
        // Ignore tracking errors so sharing still works.
    }
}

async function shareDonationReceipt(button) {
    const receiptUrl = button.dataset.receiptUrl;
    const whatsappUrl = button.dataset.whatsappUrl;
    const donorPhone = button.dataset.whatsappPhone;
    const filename = button.dataset.filename;
    const label = button.querySelector('[data-share-label]');
    const defaultLabel = label?.textContent ?? 'WhatsApp';

    if (!donorPhone) {
        showShareToast('Donor phone number is missing. Please add phone number first.');
        openWhatsApp(whatsappUrl);
        await recordWhatsappShare(button);

        return;
    }

    button.disabled = true;
    button.classList.add('opacity-70', 'cursor-wait');

    if (label) {
        label.textContent = 'Sharing...';
    }

    try {
        const response = await fetch(receiptUrl, {
            credentials: 'same-origin',
            headers: {
                Accept: 'application/pdf',
            },
        });

        if (!response.ok) {
            throw new Error('Could not load receipt PDF.');
        }

        const blob = await response.blob();
        downloadBlob(blob, filename);
        openWhatsApp(whatsappUrl);
        await recordWhatsappShare(button);
        showShareToast('Receipt downloaded. Attach the PDF in WhatsApp and send to donor.');
    } catch (error) {
        if (error?.name === 'AbortError') {
            return;
        }

        openWhatsApp(whatsappUrl);
        await recordWhatsappShare(button);
        showShareToast('Opening WhatsApp to donor. Attach the downloaded PDF receipt.');
    } finally {
        button.disabled = false;
        button.classList.remove('opacity-70', 'cursor-wait');

        if (label) {
            label.textContent = defaultLabel;
        }
    }
}

function downloadBlob(blob, filename) {
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    link.click();
    URL.revokeObjectURL(url);
}

function showShareToast(text) {
    const existing = document.getElementById('donation-share-toast');

    if (existing) {
        existing.remove();
    }

    const toast = document.createElement('div');
    toast.id = 'donation-share-toast';
    toast.className = 'fixed bottom-6 right-6 z-50 max-w-sm rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900 shadow-lg';
    toast.textContent = text;
    document.body.appendChild(toast);

    window.setTimeout(() => toast.remove(), 6000);
}

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-donation-share]');

    if (!button) {
        return;
    }

    event.preventDefault();
    shareDonationReceipt(button);
});
