function isMobileDevice() {
    return /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
}

function openWhatsApp(url) {
    if (!url) {
        return null;
    }

    if (isMobileDevice()) {
        window.location.assign(url);

        return true;
    }

    const opened = window.open(url, '_blank');

    if (!opened) {
        showShareToast('Please allow pop-ups for this site, then try Share again.');
    }

    return opened;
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
                'X-Requested-With': 'XMLHttpRequest',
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

function pdfFileFromBlob(blob, filename) {
    return new File([blob], filename, {
        type: 'application/pdf',
        lastModified: Date.now(),
    });
}

async function sharePdfWithDevice(file, shareText) {
    if (typeof navigator.share !== 'function') {
        return 'unsupported';
    }

    const shareData = {
        files: [file],
        title: 'Donation Receipt',
        text: shareText || 'Donation receipt',
    };

    if (typeof navigator.canShare === 'function' && !navigator.canShare(shareData)) {
        return 'unsupported';
    }

    try {
        await navigator.share(shareData);

        return 'shared';
    } catch (error) {
        if (error?.name === 'AbortError') {
            return 'cancelled';
        }

        return 'failed';
    }
}

async function shareDonationReceipt(button) {
    const receiptUrl = button.dataset.receiptUrl;
    const whatsappUrl = button.dataset.whatsappUrl?.trim() || '';
    const donorPhone = button.dataset.whatsappPhone?.trim() || '';
    const filename = button.dataset.filename;
    const shareText = button.dataset.shareText?.trim() || 'Donation receipt';
    const label = button.querySelector('[data-share-label]');
    const defaultLabel = label?.textContent ?? 'WhatsApp';

    if (!donorPhone || !whatsappUrl) {
        showShareToast('Add a valid 10-digit donor phone number (e.g. 9876543210) to share on WhatsApp.');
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
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error(`Could not load receipt PDF (${response.status}).`);
        }

        const blob = await response.blob();
        const file = pdfFileFromBlob(blob, filename);

        if (isMobileDevice()) {
            const shareResult = await sharePdfWithDevice(file, shareText);

            if (shareResult === 'shared') {
                await recordWhatsappShare(button);
                showShareToast('Choose WhatsApp in the share menu. PDF will be attached.');
                return;
            }

            if (shareResult === 'cancelled') {
                return;
            }
        }

        downloadBlob(blob, filename);
        openWhatsApp(whatsappUrl);
        await recordWhatsappShare(button);

        if (isMobileDevice()) {
            showShareToast('PDF saved. In WhatsApp tap Attach → Document → select the downloaded receipt.');
        } else {
            showShareToast('PDF downloaded. In WhatsApp Web click Attach (📎) and select the downloaded receipt.');
        }
    } catch (error) {
        openWhatsApp(whatsappUrl);
        await recordWhatsappShare(button);
        showShareToast(error?.message || 'Opening WhatsApp. Download receipt from the Receipt button if needed.');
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
    document.body.appendChild(link);
    link.click();
    link.remove();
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

    window.setTimeout(() => toast.remove(), 8000);
}

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-donation-share]');

    if (!button) {
        return;
    }

    event.preventDefault();
    shareDonationReceipt(button);
});
