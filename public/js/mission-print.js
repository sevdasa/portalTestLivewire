window.printMissionDocument = async function (root) {
            const source = root.querySelector('.mission-paper');

            if (!source) {
                alert('سند قابل چاپ پیدا نشد.');
                return;
            }

            // پنجره باید مستقیماً در رویداد کلیک باز شود.
            const popup = window.open(
                '',
                '_blank',
                'width=1000,height=900'
            );

            if (!popup) {
                alert('لطفاً اجازه باز شدن پنجره چاپ را در مرورگر فعال کنید.');
                return;
            }

            const doc = popup.document;

            doc.open();
            doc.write(`
                <!doctype html>
                <html lang="fa" dir="rtl">
                    <head>
                        <meta charset="utf-8">
                        <title>چاپ درخواست مأموریت</title>
                    </head>
                    <body>
                        <div id="print-sheet">
                            <div id="print-content"></div>
                        </div>
                    </body>
                </html>
            `);
            doc.close();

            // استایل‌های پروژه، از جمله فونت‌ها، حفظ می‌شوند.
            document.querySelectorAll(
                'link[rel="stylesheet"], style'
            ).forEach(element => {
                doc.head.appendChild(element.cloneNode(true));
            });

            const printStyles = doc.createElement('style');

            printStyles.textContent = `
                @page {
                    size: A4 portrait;
                    margin: 8mm;
                }

                html,
                body {
                    margin: 0 !important;
                    padding: 0 !important;
                    background: #fff !important;
                    color: #000 !important;
                    min-width: 0 !important;
                    min-height: 0 !important;
                }

                body {
                    display: block !important;
                }

                #print-sheet {
                    position: relative;
                    width: 194mm;
                    height: 280mm;
                    margin: 0;
                    padding: 0;
                    overflow: hidden;
                }

                #print-content {
                    position: absolute;
                    top: 0;
                    right: 0;
                    width: 194mm;
                    transform-origin: top right;
                }

                #print-sheet .mission-paper {
                    position: static !important;
                    width: 100% !important;
                    max-width: none !important;
                    margin: 0 !important;
                    padding: 0 !important;
                    border: 0 !important;
                    box-sizing: border-box !important;
                    font-size: 10pt !important;
                    line-height: 1.55 !important;
                    background: #fff !important;
                }

                #print-sheet,
                #print-sheet * {
                    visibility: visible !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }

                #print-sheet .document-table {
                    width: 100%;
                    border-collapse: collapse;
                    table-layout: fixed;
                }

                #print-sheet .document-table td,
                #print-sheet .document-table th {
                    padding: 5px !important;
                    border: 1px solid #222;
                    overflow-wrap: anywhere;
                }

                #print-sheet .section-label {
                    width: 24mm !important;
                }

                #print-sheet .document-header {
                    margin-bottom: 6px !important;
                }

                #print-sheet .document-header strong {
                    font-size: 15pt !important;
                }

                #print-sheet .document-meta {
                    font-size: 8pt !important;
                }

                #print-sheet .document-grid {
                    gap: 4px 12px !important;
                }

                #print-sheet p {
                    margin: 3px 0 6px !important;
                }

                #print-sheet .approval-grid > div {
                    min-height: 18mm !important;
                }

                #print-sheet .signature-placeholder {
                    min-height: 9mm !important;
                    margin-top: 4px !important;
                }

                #print-sheet img {
                    max-width: 100%;
                }

                @media print {
                    #print-sheet {
                        break-inside: avoid;
                        break-after: auto;
                    }
                }
            `;

            doc.head.appendChild(printStyles);

            const content = doc.getElementById('print-content');
            const sheet = doc.getElementById('print-sheet');

            content.appendChild(source.cloneNode(true));

            try {
                // صبر برای بارگذاری CSS
                await Promise.all(
                    Array.from(
                        doc.querySelectorAll('link[rel="stylesheet"]')
                    ).map(link => {
                        if (link.sheet) {
                            return Promise.resolve();
                        }

                        return new Promise(resolve => {
                            link.addEventListener('load', resolve, {
                                once: true
                            });

                            link.addEventListener('error', resolve, {
                                once: true
                            });

                            setTimeout(resolve, 8000);
                        });
                    })
                );

                // صبر برای فونت فارسی
                if (doc.fonts?.ready) {
                    await doc.fonts.ready;
                }

                // صبر برای تصاویر، از جمله امضاهای آینده
                await Promise.all(
                    Array.from(doc.images).map(image => {
                        if (image.complete) {
                            return Promise.resolve();
                        }

                        return new Promise(resolve => {
                            image.addEventListener('load', resolve, {
                                once: true
                            });

                            image.addEventListener('error', resolve, {
                                once: true
                            });

                            setTimeout(resolve, 8000);
                        });
                    })
                );

                await new Promise(resolve => {
                    popup.requestAnimationFrame(() => {
                        popup.requestAnimationFrame(resolve);
                    });
                });

                const failedImages = Array.from(doc.images).some(
                    image => !image.complete || image.naturalWidth === 0
                );

                if (failedImages) {
                    popup.close();

                    alert(
                        'یکی از تصاویر سند یا امضاها بارگذاری نشد. چاپ متوقف شد؛ دوباره تلاش کنید.'
                    );

                    return;
                }

                // محاسبه اندازه واقعی و جا دادن سند در یک صفحه
                const scale = Math.min(
                    1,
                    (sheet.clientHeight - 2) / content.scrollHeight,
                    (sheet.clientWidth - 2) / content.scrollWidth
                );

                content.style.transform = `scale(${scale})`;

                if (scale < 0.75) {
                    const proceed = window.confirm(
                        'متن فرم طولانی است و برای چاپ در یک صفحه کوچک می‌شود. ادامه می‌دهید؟'
                    );

                    if (!proceed) {
                        popup.close();
                        return;
                    }
                }

                popup.focus();
                popup.print();
            } catch (error) {
                popup.close();
                console.error(error);

                alert('آماده‌سازی چاپ انجام نشد. دوباره تلاش کنید.');
            }
        };
  
