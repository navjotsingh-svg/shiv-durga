async function shareDonationReceipt(button) {
    const receiptUrl = button.dataset.receiptUrl;
    const whatsappUrl = button.dataset.whatsappUrl;
    const filename = button.dataset.filename;
    const message = button.dataset.message ?? '';
    const label = button.querySelector('[data-share-label]');
    const defaultLabel = label?.textContent ?? 'WhatsApp';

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
        const file = new File([blob], filename, { type: 'application/pdf' });

        if (navigator.canShare?.({ files: [file], text: message })) {
            await navigator.share({
                title: 'Donation Receipt',
                text: message,
                files: [file],
            });

            return;
        }

        downloadBlob(blob, filename);
        window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
        showShareToast('Receipt downloaded. Attach the PDF in WhatsApp chat.');
    } catch (error) {
        if (error?.name === 'AbortError') {
            return;
        }

        window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
        showShareToast('Opening WhatsApp. Use the Receipt button to download the PDF.');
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
