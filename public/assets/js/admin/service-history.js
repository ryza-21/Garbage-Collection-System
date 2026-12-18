
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const exportButton = document.getElementById('exportPdfBtn');

    if (!exportButton) return;

    const getJson = (id) => {
        const element = document.getElementById(id);

        if (!element) return [];

        try {
            const parsed = JSON.parse(element.textContent.trim());
            return Array.isArray(parsed) ? parsed : [];
        } catch (error) {
            console.error('Unable to read ' + id, error);
            return [];
        }
    };

    const firstValue = (record, keys) => {
        if (!record || typeof record !== 'object') return null;

        for (const key of keys) {
            const value = record[key];

            if (value !== undefined && value !== null && value !== '') {
                if (typeof value === 'object' && !Array.isArray(value)) {
                    const nested = firstValue(value, [
                        'url', 'path', 'photo', 'image', 'file', 'filename'
                    ]);

                    if (nested) return nested;
                } else {
                    return value;
                }
            }
        }

        return null;
    };

    const getText = (record, keys, fallback = '—') => {
        const value = firstValue(record, keys);

        if (value === null) return fallback;

        if (typeof value === 'object') {
            return JSON.stringify(value);
        }

        return String(value);
    };

    const findPhoto = (record, keys) => {
        const direct = firstValue(record, keys);

        if (direct) return String(direct);

        // Check nested report/action objects.
        for (const nestedKey of [
            'problem_report',
            'problemReport',
            'report',
            'resolution',
            'action_resolution',
            'actionResolution',
            'evidence'
        ]) {
            const nested = record?.[nestedKey];

            if (nested && typeof nested === 'object') {
                const found = findPhoto(nested, keys);
                if (found) return found;
            }
        }

        return null;
    };

    const resolvePhotoUrl = (path) => {
        if (!path) return null;

        const value = String(path).trim();

        if (!value) return null;

        if (
            value.startsWith('data:image/') ||
            value.startsWith('blob:')
        ) {
            return value;
        }

        if (/^https?:\/\//i.test(value)) {
            return value;
        }

        if (value.startsWith('/')) {
            return window.location.origin + value;
        }

        if (value.startsWith('storage/')) {
            return window.location.origin + '/' + value;
        }

        // Laravel uploaded files are normally stored in public storage.
        return window.location.origin + '/storage/' + value.replace(/^\/+/, '');
    };

    const imageToDataUrl = async (path) => {
        const url = resolvePhotoUrl(path);

        if (!url) return null;

        if (url.startsWith('data:image/')) {
            return url;
        }

        try {
            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Image request failed: ' + response.status);
            }

            const blob = await response.blob();

            if (!blob.type.startsWith('image/')) {
                throw new Error('The file is not a supported image.');
            }

            return await new Promise((resolve, reject) => {
                const reader = new FileReader();

                reader.onload = () => resolve(reader.result);
                reader.onerror = reject;

                reader.readAsDataURL(blob);
            });

        } catch (error) {
            console.warn('Unable to load photo:', url, error);
            return null;
        }
    };

    const getImageFormat = (dataUrl) => {
        if (dataUrl.includes('image/png')) return 'PNG';
        if (dataUrl.includes('image/webp')) return 'WEBP';
        return 'JPEG';
    };

    const addPageFooter = (doc) => {
        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();
        const pageCount = doc.internal.getNumberOfPages();

        for (let page = 1; page <= pageCount; page++) {
            doc.setPage(page);
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(8);
            doc.setTextColor(130, 140, 150);

            doc.text(
                'Garbage Collection System - Service History',
                14,
                pageHeight - 8
            );

            doc.text(
                'Page ' + page + ' of ' + pageCount,
                pageWidth - 14,
                pageHeight - 8,
                { align: 'right' }
            );
        }
    };

    const getRecordId = (record) => getText(record, [
        'report_id',
        'reportId',
        'related_id',
        'relatedId',
        'resolution_id',
        'resolutionId',
        'id'
    ]);

    const getRecordDate = (record) => getText(record, [
        'created_at',
        'createdAt',
        'resolved_at',
        'resolvedAt',
        'action_date',
        'actionDate',
        'date',
        'timestamp',
        'updated_at'
    ]);

    const getRecordType = (record) => getText(record, [
        'type',
        'record_type',
        'recordType',
        'activity_type',
        'activityType'
    ], 'Service Record');

    const getRecordDescription = (record) => getText(record, [
        'description',
        'summary',
        'action_taken',
        'actionTaken',
        'remarks',
        'message',
        'details'
    ]);

    const getRecordStatus = (record) => getText(record, [
        'status',
        'resolution_status',
        'resolutionStatus'
    ]);

    const getBeforePhoto = (record) => findPhoto(record, [
        'before_photo_url',
        'beforePhotoUrl',
        'before_photo',
        'beforePhoto',
        'before_photo_path',
        'beforePhotoPath',
        'resident_photo_url',
        'residentPhotoUrl',
        'photo_url',
        'photoUrl',
        'photo_path',
        'photo'
    ]);

    const getAfterPhoto = (record) => findPhoto(record, [
        'after_photo_url',
        'afterPhotoUrl',
        'after_photo',
        'afterPhoto',
        'after_photo_path',
        'afterPhotoPath',
        'evidence_photo_url',
        'evidencePhotoUrl',
        'proof_image',
        'proofImage'
    ]);

    const isResolved = (record) => {
        const status = getRecordStatus(record).toLowerCase();

        return [
            'resolved',
            'closed',
            'completed',
            'fully resolved'
        ].includes(status);
    };

    exportButton.addEventListener('click', async function () {
        const originalHTML = exportButton.innerHTML;

        try {
            if (!window.jspdf || !window.jspdf.jsPDF) {
                alert('PDF library could not be loaded. Please check your internet connection.');
                return;
            }

            if (typeof window.jspdf.jsPDF.API.autoTable !== 'function') {
                alert('PDF table library could not be loaded. Please refresh the page.');
                return;
            }

            // Read the complete backend data, not the current table page.
            const historyRecords = getJson('serviceHistoryData');

            if (!historyRecords.length) {
                alert(
                    'No service history data was received from the server. ' +
                    'Please check the AdminController serviceHistory() method.'
                );
                return;
            }

            exportButton.disabled = true;
            exportButton.innerHTML =
                '<i class="fa-solid fa-spinner fa-spin"></i><span>Preparing PDF...</span>';

            const { jsPDF } = window.jspdf;

            const doc = new jsPDF({
                orientation: 'landscape',
                unit: 'mm',
                format: 'a4'
            });

            const pageWidth = doc.internal.pageSize.getWidth();
            const pageHeight = doc.internal.pageSize.getHeight();

            const generatedDate = new Date().toLocaleString();

            // Include all records supplied by the backend, including resolved actions.
            const records = historyRecords.filter(record =>
                record && typeof record === 'object'
            );

            const resolvedRecords = records.filter(isResolved);

            // REPORT COVER / SUMMARY
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(18);
            doc.setTextColor(24, 59, 59);
            doc.text('GARBAGE COLLECTION SYSTEM', 14, 17);

            doc.setFontSize(13);
            doc.setTextColor(71, 85, 105);
            doc.text('SERVICE HISTORY REPORT', 14, 25);

            doc.setFont('helvetica', 'normal');
            doc.setFontSize(9);
            doc.setTextColor(100, 116, 139);

            doc.text('Generated: ' + generatedDate, 14, 33);
            doc.text('Total Records: ' + records.length, 14, 39);
            doc.text('Resolved Records: ' + resolvedRecords.length, 14, 45);

            // ALL SERVICE HISTORY RECORDS
            const tableRows = records.map(record => [
                getRecordDate(record),
                getRecordType(record),
                getRecordDescription(record),
                getRecordId(record),
                getRecordStatus(record)
            ]);

            doc.autoTable({
                startY: 52,
                head: [[
                    'Date / Timestamp',
                    'Record Type',
                    'Description / Action Taken',
                    'Related ID',
                    'Status'
                ]],
                body: tableRows,
                theme: 'grid',
                styles: {
                    font: 'helvetica',
                    fontSize: 7.5,
                    cellPadding: 3,
                    overflow: 'linebreak',
                    textColor: [51, 65, 85],
                    valign: 'middle'
                },
                headStyles: {
                    fillColor: [33, 123, 128],
                    textColor: [255, 255, 255],
                    fontStyle: 'bold'
                },
                alternateRowStyles: {
                    fillColor: [245, 249, 249]
                },
                columnStyles: {
                    0: { cellWidth: 43 },
                    1: { cellWidth: 37 },
                    2: { cellWidth: 105 },
                    3: { cellWidth: 40 },
                    4: { cellWidth: 35 }
                },
                margin: {
                    top: 14,
                    left: 14,
                    right: 14,
                    bottom: 16
                }
            });

            // RESOLVED REPORTS - BEFORE AND AFTER PHOTO EVIDENCE
            const evidenceRecords = records.filter(record =>
                isResolved(record) ||
                getBeforePhoto(record) ||
                getAfterPhoto(record)
            );

            if (evidenceRecords.length > 0) {
                doc.addPage();

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(15);
                doc.setTextColor(24, 59, 59);
                doc.text('RESOLUTION PHOTO EVIDENCE', 14, 18);

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(9);
                doc.setTextColor(100, 116, 139);
                doc.text(
                    'Before photos submitted by residents and after photos uploaded by administrators.',
                    14,
                    25
                );
            }

            for (const record of evidenceRecords) {
                doc.addPage();

                const reportId = getRecordId(record);
                const status = getRecordStatus(record);
                const description = getRecordDescription(record);
                const actionTaken = getText(record, [
                    'action_taken',
                    'actionTaken',
                    'resolution',
                    'remarks',
                    'admin_remarks',
                    'adminRemarks'
                ]);

                doc.setFont('helvetica', 'bold');
                doc.setFontSize(13);
                doc.setTextColor(24, 59, 59);
                doc.text('Report ID: ' + reportId, 14, 18);

                doc.setFont('helvetica', 'normal');
                doc.setFontSize(9);
                doc.setTextColor(71, 85, 105);

                doc.text('Status: ' + status, 14, 26);

                const descriptionLines = doc.splitTextToSize(
                    'Description: ' + description,
                    pageWidth - 28
                );

                doc.text(descriptionLines, 14, 34);

                const actionY = 34 + (descriptionLines.length * 4.5) + 4;
                const actionLines = doc.splitTextToSize(
                    'Action Taken: ' + actionTaken,
                    pageWidth - 28
                );

                doc.text(actionLines, 14, actionY);

                const imageStartY = actionY + (actionLines.length * 4.5) + 9;
                const imageWidth = 125;
                const imageHeight = 83;
                const imageGap = 12;

                const beforePath = getBeforePhoto(record);
                const afterPath = getAfterPhoto(record);

                const beforeImage = beforePath
                    ? await imageToDataUrl(beforePath)
                    : null;

                const afterImage = afterPath
                    ? await imageToDataUrl(afterPath)
                    : null;

                const leftX = 14;
                const rightX = 14 + imageWidth + imageGap;

                // BEFORE PHOTO
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(10);
                doc.setTextColor(24, 59, 59);
                doc.text('BEFORE - RESIDENT REPORT', leftX, imageStartY);

                if (beforeImage) {
                    doc.addImage(
                        beforeImage,
                        getImageFormat(beforeImage),
                        leftX,
                        imageStartY + 5,
                        imageWidth,
                        imageHeight,
                        undefined,
                        'FAST'
                    );
                } else {
                    doc.setFont('helvetica', 'normal');
                    doc.setFontSize(9);
                    doc.setTextColor(180, 70, 70);

                    doc.text(
                        beforePath
                            ? 'Before photo could not be loaded.'
                            : 'No before photo submitted.',
                        leftX,
                        imageStartY + 15
                    );
                }

                // AFTER PHOTO
                doc.setFont('helvetica', 'bold');
                doc.setFontSize(10);
                doc.setTextColor(24, 59, 59);
                doc.text('AFTER - ADMIN DOCUMENTATION', rightX, imageStartY);

                if (afterImage) {
                    doc.addImage(
                        afterImage,
                        getImageFormat(afterImage),
                        rightX,
                        imageStartY + 5,
                        imageWidth,
                        imageHeight,
                        undefined,
                        'FAST'
                    );
                } else {
                    doc.setFont('helvetica', 'normal');
                    doc.setFontSize(9);
                    doc.setTextColor(180, 70, 70);

                    doc.text(
                        afterPath
                            ? 'After photo could not be loaded.'
                            : 'No after photo uploaded.',
                        rightX,
                        imageStartY + 15
                    );
                }
            }

            addPageFooter(doc);

            const fileDate = new Date().toISOString().slice(0, 10);

            doc.save('Service-History-With-Photo-Evidence-' + fileDate + '.pdf');

        } catch (error) {
            console.error('PDF Export Error:', error);
            alert('Unable to generate PDF. Check the browser console for details.');

        } finally {
            exportButton.disabled = false;
            exportButton.innerHTML = originalHTML;
        }
    });
});
