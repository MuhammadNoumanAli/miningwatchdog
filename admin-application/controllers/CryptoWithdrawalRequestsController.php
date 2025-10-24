<?php

class CryptoWithdrawalRequestsController extends AdminBaseController
{

    public function __construct($action)
    {
        parent::__construct($action);
        $this->objPrivilege->canViewCryptoWithdrawRequests();
    }

    public function index()
    {
        $this->set("frmSearch", $this->getSearchForm($this->adminLangId));
        $this->_template->render();
    }

    public function search()
    {
        $page = FatApp::getPostedData('page', FatUtility::VAR_INT, 1);
        $pageSize = FatApp::getConfig('CONF_ADMIN_PAGESIZE', FatUtility::VAR_INT, 10);
        $frm = $this->getSearchForm($this->adminLangId);
        $post = $frm->getFormDataFromArray(FatApp::getPostedData());
        $srch = CryptoWithdrawalRequest::getTransactionsSrchObj($post);
        $srch->addMultipleFields([
            'user_name', 'credential_email', 'ucwr_id', 'ucwr_amount', 'ucwr_comments',
            'ucwr_status', 'ucwr_admin_comment', 'ucwr_request_date', 'ucwr_user_id', 'ucwr_wallet_address'
        ]);
        $srch->addOrder('ucwr_id', 'DESC');
        $srch->setPageNumber($page);
        $srch->setPageSize($pageSize);
        $records = FatApp::getDb()->fetchAll($srch->getResultSet());
        if (!empty($records)) {
            $usersBalance = CryptoWallet::getUsersBalance(array_unique(array_column($records, 'ucwr_user_id')));
            foreach ($records as $key => $record) {
                $records[$key]['user_balance'] = $usersBalance[$record['ucwr_user_id']]['userBalance'];
            }
        }
        $this->set('arrListing', $records);
        $this->set('page', $page);
        $this->set('pageSize', $pageSize);
        $this->set('pageCount', $srch->pages());
        $this->set('recordCount', $srch->recordCount());
        $this->set('postedData', $post);
        $this->set('statusArr', CryptoWithdrawalRequest::getStatusArr($this->adminLangId));
        $this->set('canEdit', $this->objPrivilege->canEditCryptoWithdrawRequests(0, true));
        $this->_template->render(false, false);
    }

    public function updateStatusForm($id)
    {
        $data = CryptoWithdrawalRequest::getAttributesById($id, ['ucwr_id', 'ucwr_status']);
        $frm = $this->getStatusForm();
        $frm->fill($data);
        $this->set('frm', $frm);
        $this->set('formLayout', Language::getLayoutDirection($this->adminLangId));
        $this->_template->render(false, false);
    }

    public function updateStatus()
    {
        $this->objPrivilege->canEditCryptoWithdrawRequests();
        $frm = $this->getStatusForm();
        $post = $frm->getFormDataFromArray(FatApp::getPostedData());
        if (false == $post) {
            Message::addErrorMessage($frm->getValidationErrors());
            FatUtility::dieJsonError(Message::getHtml());
        }

        $request = new CryptoWithdrawalRequest($post['ucwr_id']);
        if (!$request->updateStatus($post, $this->adminLangId)) {
            FatUtility::dieJsonError($request->getError());
        }
        FatUtility::dieJsonSuccess(Labels::getLabel('LBL_Status_Updated_Successfully', $this->adminLangId));
    }

    private function getSearchForm()
    {
        $frm = new Form('frmSearch');
        $frm->addTextBox(Labels::getLabel('LBL_Keyword', $this->adminLangId), 'keyword');
        $frm->addTextBox(Labels::getLabel('LBL_From', $this->adminLangId), 'minprice')->requirements()->setFloatPositive(true);
        $frm->addTextBox(Labels::getLabel('LBL_To', $this->adminLangId), 'maxprice')->requirements()->setFloatPositive(true);
        $statusArr = CryptoWithdrawalRequest::getStatusArr($this->adminLangId);
        $frm->addSelectBox(Labels::getLabel('LBL_Status', $this->adminLangId), 'status', ['-1' => 'Does not matter'] + $statusArr, '', [], '');
        $frm->addDateField(Labels::getLabel('LBL_Date_From', $this->adminLangId), 'date_from', '', ['readonly' => 'readonly', 'class' => 'field--calender']);
        $frm->addDateField(Labels::getLabel('LBL_Date_To', $this->adminLangId), 'date_to', '', ['readonly' => 'readonly', 'class' => 'field--calender']);
        $fldSubmit = $frm->addSubmitButton('', 'btn_submit', Labels::getLabel('LBL_Search', $this->adminLangId));
        $fldCancel = $frm->addButton("", "btn_clear", Labels::getLabel('LBL_Clear_Search', $this->adminLangId));
        $fldSubmit->attachField($fldCancel);
        return $frm;
    }

    private function getStatusForm()
    {
        $frm = new Form('frmUpdateStatus');
        $statusArr = CryptoWithdrawalRequest::getStatusArr($this->adminLangId);
        unset($statusArr[CryptoWithdrawalRequest::STATUS_PENDING]);
        $frm->addSelectBox(Labels::getLabel('LBL_Select_Status', $this->adminLangId), 'ucwr_status', $statusArr, '', [])->requirements()->setRequired();
        $frm->addHiddenField('', 'ucwr_id');
        $frm->addTextArea(Labels::getLabel('LBL_Comments', $this->adminLangId), 'ucwr_admin_comment')->requirements()->setRequired();
        $frm->addSubmitButton('', 'btn_submit', Labels::getLabel('LBL_Save_Changes', $this->adminLangId));
        return $frm;
    }

}
