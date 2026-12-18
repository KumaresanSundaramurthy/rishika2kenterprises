<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Public document viewer — no authentication required.
 * URL: /app/flow/doc/{TransToken}    → PDF viewer shell (action bar + inline iframe)
 * URL: /app/doc/pdf/{TransToken}     → PDF download (Content-Disposition: attachment)
 * URL: /app/doc/inline/{TransToken}  → PDF inline (Content-Disposition: inline, for iframe)
 */
class Doc extends CI_Controller {

    private static array $MODULE_LABELS = [
        101 => 'Quotation',
        102 => 'Sales Order',
        103 => 'Invoice',
        104 => 'Delivery Challan',
        105 => 'Purchase Bill',
        106 => 'Purchase Order',
        107 => 'Sales Return',
        108 => 'Purchase Return',
        109 => 'Credit Note',
        110 => 'Payment Receipt',
        111 => 'Payment Voucher',
    ];

    public function __construct() {
        parent::__construct();
        // No JWT / auth middleware — public page
    }

    // ── PDF viewer shell (action bar + inline PDF iframe) ─────────────────────

    public function view(string $token = ''): void {
        $token = trim($token);
        if (empty($token) || strlen($token) > 40 || !preg_match('/^[0-9a-f\-]+$/i', $token)) {
            $this->_showError('Invalid document link.');
            return;
        }

        $resp = services_get('api/doc/' . urlencode($token), [], 20);
        if (empty($resp)) {
            $this->_showError('Document not found. The link may be invalid or the document has been deleted.');
            return;
        }
        if (!empty($resp->Error)) {
            $this->_showError($resp->Message ?? 'Document not found. The link may be invalid or the document has been deleted.');
            return;
        }

        $stub      = $resp->Stub;
        $docLabel  = self::$MODULE_LABELS[$stub->ModuleUID] ?? ($stub->TransType ?? 'Document');
        $docNumber = htmlspecialchars($stub->UniqueNumber ?? '—', ENT_QUOTES, 'UTF-8');
        $inlineUrl = base_url('doc/inline/' . $token);
        $pdfUrl    = base_url('doc/pdf/' . $token);

        $paidAmt    = (float)($stub->PaidAmount    ?? 0);
        $netAmt     = (float)($stub->NetAmount     ?? 0);
        $pendingAmt = max(0.0, round((float)($stub->BalanceAmount ?? ($netAmt - $paidAmt)), 2));

        if ($netAmt <= 0) {
            $payBadge = '';
        } elseif ($paidAmt <= 0) {
            $payBadge = '<span class="dab-badge dab-badge-pending">PENDING</span>';
        } elseif ($pendingAmt <= 0.01) {
            $payBadge = '<span class="dab-badge dab-badge-paid">PAID</span>';
        } else {
            $payBadge = '<span class="dab-badge dab-badge-partial">PARTIAL</span>';
        }

        $showPayBtn = ((int)$stub->ModuleUID === 103)
            && ($pendingAmt > 0.01)
            && !in_array($stub->DocStatus, ['Cancelled', 'Rejected', 'Draft'], true)
            && !empty(getenv('RAZORPAY_KEY_ID'));
        $pendingFmt = '&#8377;' . smartDecimal($pendingAmt);

        $payBtnHtml = '';
        if ($showPayBtn) {
            $payUrl    = htmlspecialchars(base_url('flow/pay/' . $token), ENT_QUOTES, 'UTF-8');
            $payBtnHtml = '<a class="dab-btn dab-btn-pay" href="' . $payUrl . '" title="Pay this invoice online">'
                . '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">'
                . '<rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/>'
                . '</svg> Pay ' . $pendingFmt . '</a>';
        }

        $pdfUrlEsc   = htmlspecialchars($pdfUrl, ENT_QUOTES, 'UTF-8');
        $inlineUrlJs = json_encode($inlineUrl); // safely embedded into JS string

        $html = '<!DOCTYPE html>'
            . '<html lang="en"><head>'
            . '<meta charset="UTF-8">'
            . '<meta name="viewport" content="width=device-width,initial-scale=1">'
            . '<title>' . $docLabel . ' ' . $docNumber . '</title>'
            . '<style>'
            . '*{margin:0;padding:0;box-sizing:border-box}'
            . 'html,body{height:100%;overflow:hidden;background:#525659;font-family:"Segoe UI",Arial,sans-serif}'
            /* action bar */
            . '#doc-action-bar{'
            .   'position:fixed;top:0;left:0;right:0;z-index:9999;'
            .   'background:#0f172a;height:52px;'
            .   'display:flex;align-items:center;justify-content:space-between;'
            .   'padding:0 20px;gap:12px;box-shadow:0 2px 12px rgba(0,0,0,.5)'
            . '}'
            . '#doc-action-bar .dab-info{min-width:0}'
            . '#doc-action-bar .dab-type{font-size:10px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.9px;line-height:1}'
            . '#doc-action-bar .dab-num{font-size:14px;color:#f1f5f9;font-weight:700;line-height:1.3;display:flex;align-items:center;gap:7px;flex-wrap:wrap}'
            . '#doc-action-bar .dab-btns{display:flex;align-items:center;gap:8px;flex-shrink:0}'
            . '#doc-action-bar .dab-btn{'
            .   'display:inline-flex;align-items:center;gap:5px;'
            .   'padding:7px 14px;border-radius:7px;font-size:12px;font-weight:600;'
            .   'cursor:pointer;border:none;text-decoration:none;white-space:nowrap;transition:opacity .15s'
            . '}'
            . '#doc-action-bar .dab-btn:hover:not(:disabled){opacity:.82}'
            . '#doc-action-bar .dab-btn:disabled{opacity:.45;cursor:not-allowed}'
            . '#doc-action-bar .dab-btn-print{background:#f59e0b;color:#1a1a1a}'
            . '#doc-action-bar .dab-btn-pdf{background:#3b82f6;color:#fff}'
            . '#doc-action-bar .dab-btn-pay{background:#10b981;color:#fff;box-shadow:0 0 0 2px rgba(16,185,129,.35)}'
            . '.dab-badge{padding:2px 9px;border-radius:20px;font-size:10px;font-weight:700;letter-spacing:.3px}'
            . '.dab-badge-pending{background:#fef3c7;color:#92400e}'
            . '.dab-badge-paid{background:#d1fae5;color:#065f46}'
            . '.dab-badge-partial{background:#dbeafe;color:#1e40af}'
            /* pdf wrap — sits below the fixed bar */
            . '#pdf-wrap{margin-top:52px;width:100%;height:calc(100vh - 52px);position:relative;background:#525659}'
            . '#pdf-frame{width:100%;height:100%;border:none;display:none}'
            /* loading spinner */
            . '#pdf-loading{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;color:#94a3b8;font-size:13px}'
            . '.pdf-spinner{width:36px;height:36px;border:3px solid #334155;border-top-color:#3b82f6;border-radius:50%;animation:_spin .8s linear infinite}'
            . '@keyframes _spin{to{transform:rotate(360deg)}}'
            . '#pdf-error{position:absolute;inset:0;display:none;align-items:center;justify-content:center;color:#f87171;font-size:13px;text-align:center;padding:20px}'
            . '@media(max-width:520px){'
            .   '#doc-action-bar .dab-type{display:none}'
            .   '#doc-action-bar .dab-num{font-size:12px}'
            .   '#doc-action-bar .dab-btn{padding:6px 10px;font-size:11px}'
            . '}'
            . '</style>'
            . '</head><body>'
            /* action bar */
            . '<div id="doc-action-bar">'
            .   '<div class="dab-info">'
            .     '<div class="dab-type">' . $docLabel . '</div>'
            .     '<div class="dab-num">' . $docNumber . ' ' . $payBadge . '</div>'
            .   '</div>'
            .   '<div class="dab-btns">'
            .     '<button class="dab-btn dab-btn-print" onclick="_docPrint()" disabled title="Print this document">'
            .       '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">'
            .       '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>'
            .       '</svg> Print</button>'
            .     '<a class="dab-btn dab-btn-pdf" href="' . $pdfUrlEsc . '" target="_blank" rel="noopener" title="Download as PDF">'
            .       '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">'
            .       '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>'
            .       '</svg> Download PDF</a>'
            .     $payBtnHtml
            .   '</div>'
            . '</div>'
            /* pdf viewer area */
            . '<div id="pdf-wrap">'
            .   '<iframe id="pdf-frame" src="" title="Document preview"></iframe>'
            .   '<div id="pdf-loading"><div class="pdf-spinner"></div><span>Loading document</span></div>'
            .   '<div id="pdf-error">Failed to load document. <a href="' . $pdfUrlEsc . '" style="color:#93c5fd">Download instead</a></div>'
            . '</div>'
            /* blob loader — same pattern as a4_print.js */
            . '<script>'
            . 'var _docBlobUrl=null;'
            . '/**'
            . ' * Fetches the PDF as a blob, creates a local blob URL, and injects it into the iframe.'
            . ' * @returns {void}'
            . ' */'
            . 'function _docLoadPdf(){'
            .   'fetch(' . $inlineUrlJs . ')'
            .   '.then(function(r){if(!r.ok)throw new Error("HTTP "+r.status);return r.blob();})'
            .   '.then(function(blob){'
            .     '_docBlobUrl=URL.createObjectURL(blob);'
            .     'var frame=document.getElementById("pdf-frame");'
            .     'frame.src=_docBlobUrl;'
            .     'frame.style.display="block";'
            .     'document.getElementById("pdf-loading").style.display="none";'
            .     'document.querySelector(".dab-btn-print").disabled=false;'
            .   '})'
            .   '.catch(function(){'
            .     'document.getElementById("pdf-loading").style.display="none";'
            .     'document.getElementById("pdf-error").style.display="flex";'
            .   '});'
            . '}'
            . '/**'
            . ' * Triggers the browser\'s native print dialog on the loaded PDF iframe.'
            . ' * @returns {void}'
            . ' */'
            . 'function _docPrint(){'
            .   'var frame=document.getElementById("pdf-frame");'
            .   'if(frame&&frame.contentWindow)frame.contentWindow.print();'
            . '}'
            . '_docLoadPdf();'
            . '</script>'
            . '</body></html>';

        $this->output
            ->set_status_header(200)
            ->set_content_type('text/html', 'utf-8')
            ->set_output($html)
            ->_display();
        exit;
    }

    // ── Public payment page ───────────────────────────────────────────────────

    /**
     * Renders the invoice payment page. If the invoice is already fully paid,
     * redirects to the document viewer at /flow/doc/{token}.
     *
     * @param string $token  UUID TransToken (up to 40 chars)
     * @returns void
     */
    public function pay(string $token = ''): void {
        $token = trim($token);
        if (empty($token) || strlen($token) > 40 || !preg_match('/^[0-9a-f\-]+$/i', $token)) {
            $this->_showError('Invalid payment link.');
            return;
        }

        $sResp = services_get('api/razorpay/invoiceInfo/' . urlencode($token));
        $stub  = (!empty($sResp) && !$sResp->Error) ? ($sResp->Data ?? null) : null;

        if (!$stub) {
            $this->_showError('Invoice not found or this payment link has expired.');
            return;
        }

        if ((int)$stub->ModuleUID !== 103) {
            $this->_showError('This link is not valid for an invoice payment.');
            return;
        }

        if (in_array($stub->DocStatus, ['Cancelled', 'Rejected', 'Draft'], true)) {
            $this->_showError(
                'This invoice cannot be paid online (status: ' .
                htmlspecialchars($stub->DocStatus, ENT_QUOTES, 'UTF-8') . ').'
            );
            return;
        }

        $netAmount   = max(0.0, round((float)($stub->NetAmount    ?? 0), 2));
        $alreadyPaid = max(0.0, round((float)($stub->PaidAmount   ?? 0), 2));
        $balance     = max(0.0, round((float)($stub->BalanceAmount ?? 0), 2));
        $isFullyPaid = ($balance < 1.0);

        if ($isFullyPaid) {
            redirect('flow/doc/' . $token);
            return;
        }

        $rzpEnabled = !empty(getenv('RAZORPAY_KEY_ID')) && !empty(getenv('RAZORPAY_KEY_SECRET'));

        /* OrgName + OrgLogo come directly from the invoiceInfo query — no extra API call */
        $orgName = trim((string)($stub->OrgName ?? '')) ?: 'Your Vendor';
        $orgLogo = resolveCdnUrl(trim((string)($stub->OrgLogo ?? '')));

        $this->load->view('pay/index', [
            'token'       => $token,
            'stub'        => $stub,
            'custInfo'    => $stub,
            'orgName'     => $orgName,
            'orgLogo'     => $orgLogo,
            'netAmount'   => $netAmount,
            'alreadyPaid' => $alreadyPaid,
            'balance'     => $balance,
            'isFullyPaid' => $isFullyPaid,
            'rzpEnabled'  => $rzpEnabled,
            'docUrl'      => base_url('flow/doc/' . $token),
        ]);
    }

    // ── Public receipt page ───────────────────────────────────────────────────

    /**
     * Renders the payment receipt page for a completed online invoice payment.
     *
     * @param string $token  UUID ReceiptToken (up to 40 chars)
     * @returns void
     */
    public function receipt(string $token = ''): void {
        $token = trim($token);
        if (empty($token) || strlen($token) > 40 || !preg_match('/^[0-9a-f\-]+$/i', $token)) {
            $this->_showError('Invalid receipt link.');
            return;
        }

        $sResp  = services_get('api/razorpay/receiptInfo/' . urlencode($token));
        $data   = (!empty($sResp) && !$sResp->Error) ? ($sResp->Data ?? null) : null;

        if (!$data) {
            $this->_showError('Receipt not found. The link may be invalid or the payment has been deleted.');
            return;
        }

        $orgName = trim((string)($data->OrgName ?? '')) ?: 'Your Vendor';
        $orgLogo = resolveCdnUrl(trim((string)($data->OrgLogo ?? '')));
        $docUrl  = !empty($data->TransToken)
            ? base_url('flow/doc/' . $data->TransToken)
            : null;

        $this->load->view('pay/receipt', [
            'data'    => $data,
            'orgName' => $orgName,
            'orgLogo' => $orgLogo,
            'docUrl'  => $docUrl,
        ]);
    }

    // ── PDF download (Content-Disposition: attachment) ────────────────────────

    public function pdf(string $token = ''): void {
        $this->_streamPdf($token, 'attachment');
    }

    // ── PDF inline for iframe (Content-Disposition: inline) ───────────────────

    public function inline(string $token = ''): void {
        $this->_streamPdf($token, 'inline');
    }

    // ── Shared PDF streaming ──────────────────────────────────────────────────

    private function _streamPdf(string $token, string $disposition): void {
        $token = trim($token);
        if (empty($token) || strlen($token) > 40 || !preg_match('/^[0-9a-f\-]+$/i', $token)) {
            show_404();
            return;
        }

        $base = rtrim(getenv('SERVICES_BASE_URL') ?: '', '/');
        if (!$base) { show_404(); return; }

        $filename = 'document.pdf';
        $ch = curl_init($base . '/api/doc/' . urlencode($token) . '/pdf');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HEADERFUNCTION => function ($ch2, string $line) use (&$filename): int {
                if (preg_match('/^Content-Disposition:.*filename="([^"]+)"/i', $line, $m)) $filename = $m[1];
                return strlen($line);
            },
        ]);
        $pdfBytes    = curl_exec($ch);
        $httpCode    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);

        if (!$pdfBytes || $httpCode !== 200 || stripos($contentType, 'application/pdf') !== 0) {
            show_404();
            return;
        }

        /* Bypass CI3 output class — it can mangle binary bytes via charset conversion
           or append profiler HTML, which corrupts the PDF when served inline. */
        while (ob_get_level()) ob_end_clean();
        header('Content-Type: application/pdf');
        header('Content-Disposition: ' . $disposition . '; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdfBytes));
        header('Cache-Control: private, max-age=0, must-revalidate');
        echo $pdfBytes;
        exit;
    }

    // ── Error page ────────────────────────────────────────────────────────────

    private function _showError(string $message): void {
        $this->load->view('doc/error', ['message' => $message]);
    }
}
