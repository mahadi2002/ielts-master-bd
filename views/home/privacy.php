<?php $this->layout('layouts/public', ['title' => 'Privacy Policy']); ?>
<section class="section">
  <div class="wrap prose max-w-640 mi-auto">
    <h1>Privacy Policy</h1>
    <p class="text-muted">সর্বশেষ আপডেট: <?= bn_date(date('Y-m-01')) ?></p>

    <h3>আমরা কী তথ্য রাখি</h3>
    <p>Account তৈরি করতে শুধু আপনার Email প্রয়োজন। Password কখনো Plain Text-এ রাখা হয় না —
      শুধু একটি One-way Hash সংরক্ষণ করা হয়, যা থেকে আসল Password উদ্ধার করা সম্ভব না।</p>

    <h3>কী তথ্য আমরা রাখি না</h3>
    <p>আমরা কোনো Payment বা Billing তথ্য সংগ্রহ করি না — এই App সম্পূর্ণ Free।</p>

    <h3>Account মুছে ফেলা</h3>
    <p>Account পাতা থেকে যেকোনো সময় সম্পূর্ণ Account Delete করতে পারবেন। Delete করলে আপনার
      পরিচয়সংক্রান্ত তথ্য স্থায়ীভাবে মুছে ফেলা হয়।</p>

    <h3>যোগাযোগ</h3>
    <p>কোনো প্রশ্ন থাকলে <a href="/contact" class="link-primary">Contact Us</a> পাতা থেকে যোগাযোগ করুন।</p>
  </div>
</section>
