/**
 * Context-aware Help Drawer
 * Detects the current module from the URL and renders relevant help content.
 */

(function () {
    'use strict';

    /* ------------------------------------------------------------------ */
    /* Module definitions                                                   */
    /* ------------------------------------------------------------------ */

    /**
     * @typedef {Object} HelpModule
     * @property {string} icon        - Phosphor icon class (ph ph-*)
     * @property {string} title       - Module display name
     * @property {string} overview    - 2–3 sentence description
     * @property {string[]} actions   - Key things the user can do
     * @property {string[]} tips      - Practical tips (1–2)
     */

    /** @type {Object.<string, HelpModule>} */
    var HELP_MODULES = {
        customers: {
            icon: 'ph ph-user-circle',
            title: 'Customers',
            overview: 'Manage all your customer profiles in one place — their contacts, addresses, credit limits, and transaction history. Organise customers into groups and types for easier filtering and pricing.',
            actions: [
                'Add, edit, and deactivate customer profiles',
                'Organise customers into groups and types',
                'Set credit limits and opening balances',
                'View outstanding balances and transaction history',
                'Send emails or SMS communications',
                'Export the full customer list',
            ],
            tips: [
                'Set the opening balance before recording any transactions — it cannot be changed once invoices exist against the customer.',
                'Use Customer Type to assign a price list, so the right price is applied automatically on every invoice.',
            ],
        },
        vendors: {
            icon: 'ph ph-storefront',
            title: 'Vendors',
            overview: 'Maintain your supplier records — contacts, payment terms, and purchase history. Link a vendor to a customer profile if the same party acts as both a buyer and a supplier.',
            actions: [
                'Add, edit, and deactivate vendor profiles',
                'Organise vendors into groups',
                'Set credit limits and opening balances',
                'View outstanding payables and purchase history',
                'Send communications to vendors',
                'Export the vendor list',
            ],
            tips: [
                'Use the GSTIN field to auto-fill address details — it saves time and reduces data-entry errors.',
                'Opening balance represents what you owed the vendor before going live in this system.',
            ],
        },
        products: {
            icon: 'ph ph-box',
            title: 'Products & Items',
            overview: 'Your complete product catalogue — covering everything you buy, sell, or stock. Each item can be a physical Product, a Service (no stock tracking), or a Combo bundle. Tabs across the top let you manage Items, Groups, Price Lists, Categories, Brands, and Sizes all from one place.',
            actions: [
                'Items tab — Add, edit, and deactivate individual products, services, and combos',
                'Set selling price (with or without tax), purchase price, MRP, and tax rate (GST %)',
                'Assign HSN/SAC codes for GST compliance on each item',
                'Create size and brand variants for items like clothing or hardware',
                'Groups tab — Organise related items into product groups for reporting and filtering',
                'Price Lists tab — Define customer-type or rule-based pricing that overrides the default selling price',
                'Categories tab — Create the category tree used to classify all items',
                'Brands tab — Maintain a brand master used in variant and filter workflows',
                'Sizes tab — Define size options (S, M, L, XL or numeric) used in size-variant items',
                'Set a low-stock alert threshold so the system flags items running low',
                'Mark items as "Not For Sale" to keep them in the catalogue but off invoices',
                'Export the full item list to Excel or CSV',
            ],
            tips: [
                'Mark an item as a Service to skip stock tracking — it will never appear in inventory reports or trigger low-stock alerts.',
                'Use Combo items to bundle multiple products and sell them as a single line on invoices; stock is deducted from each component automatically.',
                'Set the opening quantity and purchase price on a new item before recording any transactions — this anchors the starting stock value.',
                'Price Lists take priority over the default selling price — assign them to a customer type or specific customer so the right rate applies on every invoice.',
            ],
        },
        inventory: {
            icon: 'ph ph-database',
            title: 'Inventory',
            overview: 'Track stock levels across all your products in real time. See what\'s available, what\'s running low, and the full movement history for each item.',
            actions: [
                'View current stock quantity for every product',
                'See low-stock and out-of-stock items at a glance',
                'Drill into stock movement history (in/out timeline)',
                'Filter by product, category, or branch',
                'Export stock report',
            ],
            tips: [
                'Stock is updated automatically when you record purchases, sales, and returns — no manual entry needed.',
                'Use the Low Stock threshold on the product to get visual alerts here before you run out.',
            ],
        },
        invoices: {
            icon: 'ph ph-receipt',
            title: 'Sales Invoices',
            overview: 'Create and manage GST-compliant sales invoices for your customers. Record payments, apply credit notes, and track each invoice from Draft through to Paid.',
            actions: [
                'Create new invoices with multiple line items',
                'Apply discounts, additional charges, and tax',
                'Record full or partial payments',
                'Apply credit notes from sales returns',
                'Convert quotations or delivery challans to invoices',
                'Print, download, and share invoices',
                'Cancel or duplicate existing invoices',
            ],
            tips: [
                'Finalize an invoice to lock the transaction number — you can still record payments and make edits to certain fields afterward.',
                'Use the Prefix to maintain separate numbering series for different branches or invoice types.',
            ],
        },
        purchases: {
            icon: 'ph ph-tag',
            title: 'Purchases',
            overview: 'Record all your purchase bills from vendors. Track what you owe, apply debit notes from purchase returns, and maintain a clear payables ledger.',
            actions: [
                'Record purchase bills with multiple line items',
                'Apply tax, discounts, and additional charges',
                'Record payments against purchase bills',
                'Apply debit notes from purchase returns',
                'Duplicate and cancel purchases',
                'Download and print purchase bills',
            ],
            tips: [
                'A purchase stays in Draft until you finalize it — finalization locks the transaction number and updates stock.',
                'Debit notes are created via Purchase Returns and can be applied here to offset what you owe a vendor.',
            ],
        },
        salesreturns: {
            icon: 'ph ph-arrow-counter-clockwise',
            title: 'Sales Returns',
            overview: 'Handle goods returned by customers. A sales return generates a credit note which can be applied to any outstanding invoice or held as on-account credit for the customer.',
            actions: [
                'Create sales return against a customer',
                'Apply the credit note to an existing invoice',
                'Record a cash refund for the returned amount',
                'Track pending and applied credit notes',
                'Cancel or duplicate sales returns',
            ],
            tips: [
                'A credit note is only available once the sales return is Finalized — draft returns do not affect the customer\'s balance.',
                'You can split a credit note across multiple invoices — apply it partially to several outstanding bills.',
            ],
        },
        purchasereturns: {
            icon: 'ph ph-arrow-u-up-left',
            title: 'Purchase Returns',
            overview: 'Record goods returned to a vendor. A purchase return creates a debit note that can reduce what you owe on any open purchase bill.',
            actions: [
                'Create a purchase return against a vendor',
                'Apply the debit note to an existing purchase',
                'Track pending and applied debit notes',
                'Cancel or duplicate purchase returns',
            ],
            tips: [
                'Finalize the purchase return first — only finalized returns generate a debit note you can apply.',
                'If the vendor refunds you in cash instead, use a vendor payment record rather than applying the debit note.',
            ],
        },
        quotations: {
            icon: 'ph ph-file-text',
            title: 'Quotations',
            overview: 'Send price quotes to customers before converting them to invoices. Quotations do not affect stock or accounts — they are purely informational until converted.',
            actions: [
                'Create quotations with full line-item detail',
                'Convert a quotation directly to a sales invoice',
                'Mark quotations as Accepted, Rejected, or Expired',
                'Duplicate quotations for repeat enquiries',
                'Print or share quotation documents',
            ],
            tips: [
                'A quotation can be converted to an invoice with one click — all line items, prices, and discounts carry over.',
                'Set an expiry date on the quotation so customers know how long the pricing is valid.',
            ],
        },
        salesorders: {
            icon: 'ph ph-shopping-cart-simple',
            title: 'Sales Orders',
            overview: 'Confirm customer orders before dispatching goods. A sales order locks in the items and quantities, which can then be fulfilled via delivery challans or converted directly to invoices.',
            actions: [
                'Create sales orders from confirmed customer orders',
                'Convert a sales order to a delivery challan for dispatch',
                'Convert a sales order directly to an invoice',
                'Track order status (Draft, Confirmed, Fulfilled, Cancelled)',
                'Duplicate and cancel sales orders',
            ],
            tips: [
                'Use sales orders when you need to track what\'s been committed to a customer but not yet delivered or billed.',
                'A single sales order can be partially fulfilled over multiple delivery challans.',
            ],
        },
        purchaseorders: {
            icon: 'ph ph-shopping-cart',
            title: 'Purchase Orders',
            overview: 'Raise purchase orders to vendors before goods arrive. A purchase order communicates your requirements and can be referenced when the purchase bill is recorded.',
            actions: [
                'Create purchase orders for vendors',
                'Track PO status (Draft, Sent, Received, Cancelled)',
                'Duplicate and cancel purchase orders',
                'Print and share purchase order documents',
            ],
            tips: [
                'Purchase orders are for tracking and communication only — they do not affect stock or accounts until a purchase bill is recorded.',
                'Use the Prefix to maintain separate series for different departments or locations.',
            ],
        },
        deliverychallans: {
            icon: 'ph ph-truck',
            title: 'Delivery Challans',
            overview: 'Track the physical dispatch of goods to customers. A delivery challan records what left your warehouse and can later be converted to an invoice once the customer accepts the delivery.',
            actions: [
                'Create delivery challans from sales orders or independently',
                'Record partial deliveries against a single order',
                'Mark challans as Dispatched, Delivered, or Returned',
                'Process partial returns on delivered challans',
                'Convert a delivered challan to a sales invoice',
            ],
            tips: [
                'Always convert the challan to an invoice after delivery is confirmed — the challan itself does not generate any accounting entry.',
                'Partial returns let you handle scenarios where only some items come back, without cancelling the entire challan.',
            ],
        },
        payments: {
            icon: 'ph ph-credit-card',
            title: 'Payments',
            overview: 'View and manage all customer payments in one place. Payments can be recorded directly from invoices, but this module gives you a consolidated view of every receipt and its current status.',
            actions: [
                'View all customer payment records',
                'Filter payments by customer, date, or type',
                'Delete payments that were recorded in error',
                'Manage customer bank accounts for payment recording',
                'Export the payments list',
            ],
            tips: [
                'Payments are linked to specific invoices — deleting a payment will restore the invoice\'s outstanding balance automatically.',
                'On-account payments are held as credits against the customer and can be applied to future invoices.',
            ],
        },
        expenses: {
            icon: 'ph ph-wallet',
            title: 'Expenses',
            overview: 'Record and track all business expenses — rent, utilities, salaries, and other operating costs. Categorise expenses and record how and when they were paid.',
            actions: [
                'Record expenses with category and vendor',
                'Specify payment method and payment date',
                'Record partial payments for pending expenses',
                'Attach receipts and supporting documents',
                'Cancel and duplicate expense records',
                'Filter and export expense reports',
            ],
            tips: [
                'Create expense categories first so every expense is properly classified for reporting.',
                'A pending expense means you\'ve recorded the liability but haven\'t paid yet — mark it paid when you settle it.',
            ],
        },
        indirectincome: {
            icon: 'ph ph-coins',
            title: 'Other Income',
            overview: 'Record income that doesn\'t come from direct sales — interest received, rental income, commissions, and similar non-trading receipts. Keep these separate from your main sales for cleaner reporting.',
            actions: [
                'Record other income with category and source',
                'Specify payment method and receipt date',
                'Track partial receipts for pending income',
                'Attach supporting documents',
                'Cancel and duplicate income records',
                'Export income reports',
            ],
            tips: [
                'Use meaningful categories (e.g. "Bank Interest", "Commission Received") so your P&L report is easy to read.',
                'A pending status means the income is recognised but not yet received — update it when the money arrives.',
            ],
        },
        accounting: {
            icon: 'ph ph-chart-bar',
            title: 'Accounting',
            overview: 'Access all financial reports and accounting tools — journals, ledgers, trial balance, profit & loss, balance sheet, and bank reconciliation. Everything you need for a complete financial picture.',
            actions: [
                'View and post manual journal entries',
                'Reconcile bank statements',
                'Set up recurring journal entries',
                'Generate Trial Balance, P&L, and Balance Sheet',
                'View the Day Book for a full daily transaction log',
                'Analyse financial ratios and cash flow',
            ],
            tips: [
                'Use Manual Journals for adjustments and corrections — all other entries are posted automatically by the system.',
                'Run Bank Reconciliation monthly to catch any discrepancies between your records and bank statements.',
            ],
        },
        hrms: {
            icon: 'ph ph-users-three',
            title: 'HRMS',
            overview: 'Manage your team — staff profiles, roles, salary advances, and login access. Keep HR records alongside your business operations without needing a separate system.',
            actions: [
                'Add and manage staff profiles',
                'Assign roles and login access',
                'Record and track salary advance requests',
                'View staff details and employment information',
            ],
            tips: [
                'Only staff with "Has Login Access" enabled can log into the system — this is separate from their HR profile.',
                'Salary advances are tracked against each staff member and can be settled gradually over time.',
            ],
        },

        /* ── Additional pages ── */

        dashboard: {
            icon: 'ph ph-squares-four',
            title: 'Dashboard',
            overview: 'Your business at a glance — real-time KPIs, sales trends, receivables, payables, and low-stock alerts all in one view. The dashboard pulls live data so the numbers are always current.',
            actions: [
                'View today\'s sales, purchases, and outstanding amounts',
                'Monitor top-selling products and customers',
                'See low-stock alerts and pending tasks',
                'Track receivables and payables summary',
                'Navigate quickly to any module from the sidebar',
            ],
            tips: [
                'Pin the dashboard as your starting point — it surfaces actionable information like overdue invoices and low stock before you go digging.',
                'KPI cards link directly to the relevant module, so clicking a figure takes you straight to the filtered list.',
            ],
        },

        reports: {
            icon: 'ph ph-chart-line',
            title: 'Reports',
            overview: 'Business intelligence across all your transactions — sales, purchases, stock movement, receivables, payables, and more. Filter by date range, branch, customer, or vendor and export to Excel or PDF.',
            actions: [
                'Generate sales, purchase, and return summary reports',
                'View customer-wise and vendor-wise outstanding reports',
                'Analyse stock movement and valuation reports',
                'Filter by date range, customer, vendor, or category',
                'Export any report to Excel or PDF',
                'View day-wise, month-wise, and yearly comparisons',
            ],
            tips: [
                'Use the date range picker to compare the same period across different years — useful for spotting seasonal trends.',
                'Export to Excel when you need to build a custom analysis or share data with your accountant.',
            ],
        },

        proformainvoices: {
            icon: 'ph ph-file',
            title: 'Proforma Invoices',
            overview: 'Issue preliminary invoices to customers before the actual sale is confirmed. A proforma invoice communicates the expected price and terms without creating a financial entry — it is converted to a sales invoice once the order is confirmed.',
            actions: [
                'Create proforma invoices with full line-item detail',
                'Convert a proforma invoice to a sales invoice',
                'Print and share proforma invoice documents',
                'Duplicate proformas for repeat customer requests',
                'Track status (Draft, Sent, Converted, Cancelled)',
            ],
            tips: [
                'A proforma invoice does not affect stock, accounts, or GST — it is a commitment document only.',
                'Converting a proforma to an invoice carries over all line items, prices, and discounts automatically.',
            ],
        },

        rental: {
            icon: 'ph ph-clock',
            title: 'Rental',
            overview: 'Manage rental transactions for items marked as rentable in your product catalogue. Track rental periods, security deposits, return schedules, and outstanding dues — all linked to your customer records.',
            actions: [
                'Create rental orders with start and end dates',
                'Calculate charges based on hourly, half-day, full-day, or fixed rates',
                'Track security deposits and damage penalties',
                'Record returns and late-return charges',
                'View open rentals and overdue returns',
                'Convert a rental to an invoice for billing',
            ],
            tips: [
                'Configure rental rates (hourly, daily, penalty) on each product in the Products module before creating a rental order.',
                'The system calculates the rental charge automatically based on the duration — override it on the form if the actual agreed price differs.',
            ],
        },

        storage: {
            icon: 'ph ph-hard-drives',
            title: 'Storage',
            overview: 'Manage file attachments and documents linked to your transactions and records. Upload, organise, and retrieve supporting documents like bills, contracts, and certificates from one centralised location.',
            actions: [
                'Browse all uploaded files across transactions',
                'Filter files by module, date, or uploader',
                'Download or preview attached documents',
                'Delete files that are no longer needed',
            ],
            tips: [
                'Files attached directly on a transaction form (invoices, purchases, etc.) are automatically stored here and linked back to the source record.',
                'Use meaningful file names before uploading — it makes retrieval much faster when searching by document name.',
            ],
        },

        todos: {
            icon: 'ph ph-clipboard-text',
            title: 'Tasks (To-do)',
            overview: 'Create and assign tasks for yourself and your team. Keep follow-ups, reminders, and business action items organised with due dates and priority levels so nothing falls through the cracks.',
            actions: [
                'Create tasks with title, description, and due date',
                'Assign tasks to specific team members',
                'Set priority (Low, Medium, High)',
                'Mark tasks as In Progress, Completed, or Cancelled',
                'Filter tasks by assignee, status, or due date',
            ],
            tips: [
                'Link a task to a customer or transaction (invoice, purchase) for context — the reference appears on the task card.',
                'Review overdue tasks first thing each day — sort by due date to see what\'s most urgent.',
            ],
        },

        users: {
            icon: 'ph ph-user-list',
            title: 'Staff & Users',
            overview: 'Manage all staff profiles, login credentials, and system access from here. Control who can log in, what role they are assigned, and what personal details are on record.',
            actions: [
                'Add and edit staff profiles with personal and employment details',
                'Enable or disable login access per staff member',
                'Assign a system role to control what each user can see and do',
                'Reset passwords for staff who are locked out',
                'Deactivate staff who have left the organisation',
                'View staff list filtered by department, role, or status',
            ],
            tips: [
                'Enable "Has Login Access" only for staff who actively use the system — keeping inactive accounts disabled reduces security risk.',
                'Assigning the correct role at the time of creation is important; role permissions control every module the staff member can access.',
            ],
        },

        roles: {
            icon: 'ph ph-shield',
            title: 'Roles & Permissions',
            overview: 'Define what each type of user can see and do in the system. Create roles, assign module-level permissions (view, add, edit, delete), and control tab visibility — then assign roles to staff.',
            actions: [
                'Create and name custom roles (e.g. Sales Executive, Accountant)',
                'Set module-level permissions: View, Add, Edit, Delete',
                'Control which tabs are visible for each role',
                'Assign roles to staff members',
                'Clone an existing role to create a similar one faster',
            ],
            tips: [
                'Start with a restrictive role and open up permissions as needed — it is safer than starting with full access and removing things later.',
                'Changes to a role take effect the next time the affected user loads a page — no need to log them out and back in manually.',
            ],
        },

        departments: {
            icon: 'ph ph-buildings',
            title: 'Departments',
            overview: 'Define the organisational departments in your business. Departments are used to categorise staff and filter records across HRMS modules like attendance, payroll, and salary advances.',
            actions: [
                'Add and edit department names',
                'Deactivate departments that are no longer in use',
                'View how many staff members belong to each department',
            ],
            tips: [
                'Create departments before adding staff — you can assign a department when creating or editing a staff profile.',
                'Inactive departments are hidden from new staff assignments but existing records linked to them are retained.',
            ],
        },

        designations: {
            icon: 'ph ph-identification-badge',
            title: 'Designations',
            overview: 'Manage job titles and designations used across your organisation. Designations appear on staff profiles, payslips, and HR reports.',
            actions: [
                'Add, edit, and deactivate designations',
                'Assign designations to staff during profile creation',
                'View staff count per designation',
            ],
            tips: [
                'Keep designation names consistent with what appears on official documents and payslips — changes here update everywhere automatically.',
            ],
        },

        holidays: {
            icon: 'ph ph-calendar',
            title: 'Holidays',
            overview: 'Define the official holiday calendar for your organisation. Holiday dates are used in attendance calculations to ensure public holidays are not counted as absences.',
            actions: [
                'Add public and company holidays with dates and names',
                'Edit or remove holidays that were entered incorrectly',
                'View the full holiday calendar for the year',
            ],
            tips: [
                'Set up the holiday list at the start of each financial year — attendance calculations use it throughout, so missing holidays can cause incorrect payroll deductions.',
            ],
        },

        salaryadvances: {
            icon: 'ph ph-currency-circle-dollar',
            title: 'Salary Advances',
            overview: 'Record and track salary advance requests from staff. Each advance is linked to a staff member and can be settled in instalments through payroll deductions.',
            actions: [
                'Record a new salary advance for a staff member',
                'View pending, partially-settled, and fully-settled advances',
                'Track repayment progress per staff member',
                'Approve or reject advance requests',
                'Filter advances by staff member, department, or status',
            ],
            tips: [
                'Advances linked to payroll are deducted automatically in the payroll run — no need to remember to subtract them manually.',
                'Set a reasonable instalment amount when recording the advance so the repayment does not burden the staff member\'s monthly take-home too heavily.',
            ],
        },

        attendance: {
            icon: 'ph ph-calendar-check',
            title: 'Attendance',
            overview: 'Track daily attendance for all staff. Record present, absent, half-day, and leave entries. Attendance data feeds directly into payroll calculations.',
            actions: [
                'Mark daily attendance for all staff',
                'Record half-days and leave entries',
                'View monthly attendance summary per staff member',
                'Filter by department or date range',
                'Export attendance report',
            ],
            tips: [
                'Mark attendance every day — gaps in the attendance log are treated as absent when payroll runs, which can lead to incorrect salary calculations.',
                'Use the bulk-mark option to quickly set attendance for all present staff in one action instead of marking each one individually.',
            ],
        },

        payroll: {
            icon: 'ph ph-calculator',
            title: 'Payroll',
            overview: 'Process monthly salary runs for all staff. Payroll uses attendance records, salary structure, and any pending advances to compute the net payable amount for each staff member.',
            actions: [
                'Run monthly payroll for all or selected staff',
                'Review computed gross, deductions, and net salary',
                'Apply salary advance deductions automatically',
                'Mark payroll as paid and generate payslips',
                'View payroll history by month',
                'Export payroll summary to Excel',
            ],
            tips: [
                'Always finalise attendance and add any advance deductions before running payroll — corrections after payslips are generated require a full re-run.',
                'Review the payroll summary screen carefully before confirming — the system shows gross, deductions, and net for every staff member side by side.',
            ],
        },

        payslips: {
            icon: 'ph ph-file-text',
            title: 'Payslips',
            overview: 'View, download, and share salary slips for all processed payroll periods. Each payslip shows earnings, deductions, and net pay in a formatted document ready to send to the staff member.',
            actions: [
                'View payslips for any month and staff member',
                'Download payslips as PDF',
                'Print payslips for physical distribution',
                'Filter payslips by month, department, or staff member',
            ],
            tips: [
                'Payslips are generated automatically when payroll is marked as paid — no manual step required.',
                'Share the PDF directly with staff via WhatsApp or email — the formatted layout is designed to be clear and professional.',
            ],
        },

        activitylog: {
            icon: 'ph ph-clock-counter-clockwise',
            title: 'Activity Log',
            overview: 'A full audit trail of every action taken in the system — who created, edited, deleted, or cancelled which record and when. Use it to investigate discrepancies or review changes made by specific users.',
            actions: [
                'Browse all system events chronologically',
                'Filter by user, module, action type, or date range',
                'View the before and after state of edited records',
                'Identify who made a specific change and when',
                'Export the log for compliance or audit purposes',
            ],
            tips: [
                'Filter by user + date to quickly investigate what a specific staff member did during a given period.',
                'The "Before / After" diff on edit events shows exactly which fields changed — useful for catching accidental modifications.',
            ],
        },

        settings: {
            icon: 'ph ph-gear',
            title: 'Settings',
            overview: 'Configure your organisation\'s preferences — general settings, transaction number formats, tax defaults, date formats, currency, and display options. Changes here apply system-wide.',
            actions: [
                'Set date format, currency symbol, and decimal places',
                'Configure transaction number prefixes and series',
                'Set default tax rates and pricing modes',
                'Enable or disable features like stock tracking and stats',
                'Configure email and notification settings',
                'Manage branch and financial year settings',
            ],
            tips: [
                'Review settings thoroughly before going live — changing the transaction number format or currency after transactions are recorded can cause confusion in reports.',
                'Tax defaults set here are applied automatically on new products and invoices — set them to the most commonly used rate to save time.',
            ],
        },

        branches: {
            icon: 'ph ph-map-pin',
            title: 'Branches',
            overview: 'Define and manage the physical or operational branches of your organisation. Branches can have separate transaction series, addresses, and assigned staff — useful for businesses operating across multiple locations.',
            actions: [
                'Add and edit branch details (name, address, GSTIN)',
                'Assign a default branch to users',
                'Filter transactions by branch',
                'Set branch-specific invoice prefixes',
                'Deactivate branches no longer in operation',
            ],
            tips: [
                'Each branch can have its own GSTIN if your GST registration is location-wise — ensure the correct GSTIN is set so it prints on invoices.',
                'Set a default branch for each user so their transactions are automatically tagged to the right location without manual selection each time.',
            ],
        },

        drive: {
            icon: 'ph ph-cloud',
            title: 'Drive',
            overview: 'A centralised file storage area for your organisation. Upload company documents, certificates, templates, and any other files you want accessible to your team from within the system.',
            actions: [
                'Upload files to the shared drive',
                'Organise files into folders',
                'Download or preview uploaded documents',
                'Delete files that are no longer needed',
                'Control access to files by folder or type',
            ],
            tips: [
                'Store frequently referenced documents here (GST certificates, licence copies, templates) so the team doesn\'t have to ask for them every time.',
            ],
        },

        purchasepricelist: {
            icon: 'ph ph-tag',
            title: 'Purchase Price List',
            overview: 'Maintain vendor-specific purchase prices for your products. When a purchase is recorded against a vendor, the system can auto-fill the last agreed price from this list.',
            actions: [
                'Add and update purchase prices per vendor per product',
                'View price history for a product across different vendors',
                'Set vendor-specific cost prices for accurate margin calculation',
                'Export the purchase price list',
            ],
            tips: [
                'Keeping this list updated ensures purchase bills are filled with accurate costs automatically, reducing manual entry and pricing errors.',
            ],
        },

        packinglists: {
            icon: 'ph ph-package',
            title: 'Packing Lists',
            overview: 'Generate and manage packing lists for outgoing shipments. A packing list details which items are packed in which box or shipment, supporting accurate dispatch and delivery verification.',
            actions: [
                'Create packing lists linked to delivery challans or orders',
                'Add box-wise item breakdown for multi-box shipments',
                'Print packing list documents for dispatch teams',
                'Track packing list status (Packed, Dispatched)',
            ],
            tips: [
                'Create the packing list after the delivery challan is confirmed — it references the same line items so there is no double-entry.',
            ],
        },

        barcodeconfig: {
            icon: 'ph ph-barcode',
            title: 'Barcode Configuration',
            overview: 'Configure barcode label layouts for your products. Set the label size, fields to display (name, price, SKU, barcode), and printing format — then generate and print labels in bulk.',
            actions: [
                'Define barcode label size and layout',
                'Choose which fields appear on the label (name, price, SKU, barcode)',
                'Generate barcodes for selected products',
                'Print labels in bulk or individually',
                'Save multiple layout templates for different label sizes',
            ],
            tips: [
                'Match the label size setting to the actual label paper you load in the printer before generating — a size mismatch misaligns the print.',
                'Use the SKU or Part Number field as the barcode value for items you need to scan during billing.',
            ],
        },

        profile: {
            icon: 'ph ph-user-circle',
            title: 'My Profile',
            overview: 'View and update your personal account details — name, email, contact number, profile picture, and password. Changes here affect only your own account.',
            actions: [
                'Update your display name and contact details',
                'Change your profile picture',
                'Change your login password',
                'View your assigned role and permissions',
                'Set your preferred date and display format',
            ],
            tips: [
                'Change your password regularly for account security — use a strong password with a mix of letters, numbers, and symbols.',
                'Your profile picture appears in the navigation bar and on documents — keep it professional.',
            ],
        },

        organisation: {
            icon: 'ph ph-buildings',
            title: 'Organisation',
            overview: 'Manage your company\'s master details — name, address, logo, GSTIN, PAN, and contact information. These details appear on all printed and PDF documents like invoices and purchase orders.',
            actions: [
                'Update company name, address, and contact details',
                'Upload or change the company logo',
                'Set GSTIN, PAN, and other registration numbers',
                'Configure bank account details for printing on invoices',
                'Set the financial year start month',
            ],
            tips: [
                'The logo and address you set here print on every invoice, purchase order, and other document — keep them accurate and up to date.',
                'Set your GSTIN correctly — it determines how GST is calculated and printed on tax invoices.',
            ],
        },

        subscription: {
            icon: 'ph ph-crown',
            title: 'Subscription',
            overview: 'View your current plan, usage, and billing history. Upgrade your plan to unlock additional modules or increase user limits. Manage auto-renewal and payment methods from here.',
            actions: [
                'View your active plan and its expiry date',
                'See which modules are included in your current plan',
                'Upgrade or change your subscription plan',
                'View past invoices and payment history',
                'Manage auto-renewal settings',
            ],
            tips: [
                'Renew before your plan expires to avoid any disruption to access — the system sends reminder notifications as the expiry approaches.',
                'Upgrading mid-cycle is prorated — you only pay for the remaining days on the new plan.',
            ],
        },
    };

    /* ------------------------------------------------------------------ */
    /* Module detection                                                     */
    /* ------------------------------------------------------------------ */

    /**
     * Detects the current module key from the URL path.
     * Scans all segments so sub-paths like /app/products still match.
     * @returns {string|null}
     */
    function detectModule() {
        var aliases = { challan: 'deliverychallans', challans: 'deliverychallans' };
        var segments = window.location.pathname.toLowerCase().replace(/^\//, '').split('/');
        for (var i = 0; i < segments.length; i++) {
            var seg = segments[i];
            if (aliases[seg]) return aliases[seg];
            if (HELP_MODULES[seg]) return seg;
        }
        return null;
    }

    /* ------------------------------------------------------------------ */
    /* Render                                                               */
    /* ------------------------------------------------------------------ */

    /**
     * Builds the inner HTML for the drawer body.
     * @param {HelpModule} mod
     * @returns {string}
     */
    function buildBody(mod) {
        var actionsHtml = mod.actions.map(function (a) {
            return '<li>' + _esc(a) + '</li>';
        }).join('');

        var tipsHtml = mod.tips.map(function (t) {
            return '<div class="apex-help-tip"><i class="ph ph-lightbulb"></i><span>' + _esc(t) + '</span></div>';
        }).join('');

        return (
            '<div class="apex-help-section">' +
                '<h6 class="apex-help-section-label">What is this module?</h6>' +
                '<p class="apex-help-overview">' + _esc(mod.overview) + '</p>' +
            '</div>' +
            '<div class="apex-help-section">' +
                '<h6 class="apex-help-section-label">What you can do here</h6>' +
                '<ul class="apex-help-actions">' + actionsHtml + '</ul>' +
            '</div>' +
            '<div class="apex-help-section">' +
                '<h6 class="apex-help-section-label">Tips</h6>' +
                tipsHtml +
            '</div>'
        );
    }

    /**
     * Renders the fallback when no module is matched.
     * @returns {string}
     */
    function buildFallback() {
        return (
            '<div class="apex-help-section">' +
                '<p class="apex-help-overview">Navigate to a specific module (Customers, Invoices, Products, etc.) to see help content for that page.</p>' +
            '</div>'
        );
    }


    /* ------------------------------------------------------------------ */
    /* Drawer open / close                                                  */
    /* ------------------------------------------------------------------ */

    var $drawer   = null;
    var $backdrop = null;
    var isOpen    = false;

    function openDrawer() {
        if (isOpen) return;

        var key = detectModule();
        var mod = key ? HELP_MODULES[key] : null;

        // Populate content
        if (mod) {
            $('#apexHelpIcon').attr('class', mod.icon);
            $('#apexHelpTitle').text(mod.title);
            $('#apexHelpBody').html(buildBody(mod));
        } else {
            $('#apexHelpIcon').attr('class', 'ph ph-question');
            $('#apexHelpTitle').text('Help');
            $('#apexHelpBody').html(buildFallback());
        }

        $drawer.addClass('open');
        $('body').addClass('apex-help-open');
        isOpen = true;
    }

    function closeDrawer() {
        if (!isOpen) return;
        $drawer.removeClass('open');
        $('body').removeClass('apex-help-open');
        isOpen = false;
    }

    /* ------------------------------------------------------------------ */
    /* Init                                                                 */
    /* ------------------------------------------------------------------ */

    $(document).ready(function () {
        $drawer   = $('#apexHelpDrawer');
        $backdrop = $drawer.find('.apex-help-drawer-backdrop');

        $('#apexHelpBtn').on('click', function () {
            isOpen ? closeDrawer() : openDrawer();
        });

        $('#apexHelpClose').on('click', closeDrawer);
        $backdrop.on('click', closeDrawer);

        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && isOpen) closeDrawer();
        });
    });

}());
