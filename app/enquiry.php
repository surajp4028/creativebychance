<?php
$error = ''; $success = $_SERVER['REQUEST_METHOD'] !== 'POST' && !empty($_SESSION['enquiry_sent']); unset($_SESSION['enquiry_sent']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['intent'] ?? '') === 'prepare-brief') {
        $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        if (strlen($email) > 254 || !filter_var($email,FILTER_VALIDATE_EMAIL)) {
            $email = '';
            $error = 'Please enter a valid email address.';
        }
        return;
    }
    try {
        $name = field('name',120); $email=field('email',254); $service=field('service',200,false); $message=field('message',4000);
        if (!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new DomainException('Please enter a valid email address.');
        if ($service !== '' && !in_array($service,array_column($services,'title'),true)) throw new DomainException('Choose a service from the list.');
        if (time() - ($_SESSION['last_enquiry'] ?? 0) < 30) throw new DomainException('Please wait a moment before sending another brief.');
        $company = field('company',120,false);
        $timeline = field('timeline',60,false);
        $budget = field('budget',60,false);
        $context = [];
        if (!empty($reference)) $context[]='Project reference — '.$reference['title'].' ('.entry_url($reference,'projects').')';
        foreach (['Brand or company'=>$company,'Target timeline'=>$timeline,'Budget range'=>$budget] as $label=>$value) {
            if ($value !== '') $context[] = $label.' — '.$value;
        }
        $inboxMessage = $message.($context ? "\n\n".implode("\n",$context) : '');
        query('INSERT INTO enquiries (name,email,service,message,created_at) VALUES (?,?,?,?,?)',[$name,$email,$service,$inboxMessage,gmdate('Y-m-d H:i:s')]);
        $_SESSION['enquiry_sent'] = true; $_SESSION['last_enquiry'] = time();
        redirect('/contact#contact');
    } catch (DomainException $e) {
        $error=$e->getMessage();
        foreach (['name','email','service','message','company','timeline','budget'] as $key) {
            $$key=is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
        }
    }
}
