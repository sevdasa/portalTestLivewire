window.printMissionA4 = async function (button) {
    const source = button.closest('.mission-show')?.querySelector('.mission-paper');
    if (!source) return;
    const popup = window.open('', '_blank');
    if (!popup) {
        alert('لطفاً اجازهٔ باز شدن پنجرهٔ چاپ را بدهید.');
        return;
    }
    const doc = popup.document;
    doc.open();
    doc.write('<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8"><title>چاپ حکم مأموریت</title></head><body><div id="mission-a4"></div></body></html>');
    doc.close();
    const base = doc.createElement('base');
    base.href = document.baseURI;
    doc.head.prepend(base);
    const styles = Array.from(document.querySelectorAll('link[rel="stylesheet"], style')).filter(node => !node.closest('.mission-show'));
    const loaded = styles.map(node => {
        const copy = node.cloneNode(true);
        const ready = copy.tagName === 'LINK' ? new Promise(resolve => {
            copy.addEventListener('load', resolve, { once: true });
            copy.addEventListener('error', resolve, { once: true });
        }) : Promise.resolve();
        doc.head.append(copy);
        return ready;
    });
    const css = doc.createElement('style');
    css.textContent = `
        @page { size: A4 portrait; margin: 8mm; }
        html, body { display: block !important; margin: 0 !important; padding: 0 !important; min-height: 0 !important; background: white !important; }
        #mission-a4, #mission-a4 * { visibility: visible !important; box-sizing: border-box; }
        #mission-a4 { width: 193mm; margin: 0 auto; color: #111; print-color-adjust: exact; }
        #mission-a4 .mission-paper { position: static !important; width: 193mm; max-width: none; margin: 0 auto; padding: 0; border: 0; font-size: 10pt; line-height: 1.4; background: white; }
        #mission-a4 .document-header, #mission-a4 .approval-grid { display: flex; justify-content: space-between; gap: 8px; }
        #mission-a4 .approval-grid > div { flex: 1; text-align: center; }
        #mission-a4 .document-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3px 12px; }
        #mission-a4 .draft-notice { text-align: center; border: 1px dashed #777; margin: 4px 0; }
        #mission-a4 table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        #mission-a4 th, #mission-a4 td { border: 1px solid #222; padding: 4px 6px; overflow-wrap: anywhere; }
        #mission-a4 .section-label { width: 90px; background: #f1f5f9; text-align: center; }
        #mission-a4 p { margin: 2px 0 4px; }
        #mission-a4 img { max-height: 44px !important; max-width: 100%; object-fit: contain; }
        #mission-a4 .signature-placeholder { text-align: left; }
        #mission-a4 .preserve-lines { white-space: pre-line; }
    `;
    doc.head.append(css);
    const sheet = doc.getElementById('mission-a4');
    const paper = doc.importNode(source, true);
    sheet.append(paper);
    const images = Array.from(paper.querySelectorAll('img'));
    images.forEach(img => { img.loading = 'eager'; });
    await Promise.race([Promise.all(loaded), new Promise(resolve => setTimeout(resolve, 4000))]);
    const assets = Promise.all([doc.fonts?.ready, ...images.map(img => img.decode().catch(() => {}))]);
    await Promise.race([assets, new Promise(resolve => setTimeout(resolve, 6000))]);
    if (popup.closed) return;
    if (images.some(img => !img.complete || !img.naturalWidth)) {
        popup.alert('یکی از تصاویر یا امضاها بارگذاری نشد؛ چاپ خودکار انجام نشد.');
        return;
    }
    // A4 height minus margins, with a small buffer for browser rounding.
    const heightLimit = 277 * 96 / 25.4;
    const height = paper.getBoundingClientRect().height;
    if (height > heightLimit) paper.style.zoom = String(heightLimit / height);
    popup.focus();
    popup.print();
};
