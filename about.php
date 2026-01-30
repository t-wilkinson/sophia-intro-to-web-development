<?php include "header.php"; ?>

<main class="max-w-7xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
  <div class="grid lg:grid-cols-2 gap-16">
    <!-- Text Section -->
    <div>
      <h1 class="text-4xl text-midnight mb-8">Our Heritage</h1>
      <div class="space-y-6 text-lg text-gray-700 leading-relaxed">
        <p>
          Book Haven Bookstore is a long-standing bookstore that has adapted to new times. It provides a diverse selection of reading materials and services that can be purchased from the website.
        </p>

        <div class="bg-paper p-8 rounded-2xl shadow-inner mt-8">
          <h2 class="title-large text-2xl text-romantic mb-4">Business Hours</h2>
          <ul class="space-y-3 font-medium text-midnight">
            <li class="flex justify-between border-b border-midnight/10 pb-2">
              <span>Monday – Friday</span>
              <span>9:00 AM – 8:00 PM</span>
            </li>
            <li class="flex justify-between border-b border-midnight/10 pb-2">
              <span>Saturday</span>
              <span>10:00 AM – 6:00 PM</span>
            </li>
            <li class="flex justify-between">
              <span>Sunday</span>
              <span>11:00 AM – 5:00 PM</span>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Form Section -->
    <div class="bg-white p-8 md:p-12 rounded-3xl shadow-2xl border border-gray-100">
      <h2 class="title-impact text-2xl text-midnight mb-2">Feedback & Custom Orders</h2>
      <p class="text-sm text-gray-500 mb-8">Have thoughts to share? Let us know below.</p>

      <form id="feedbackForm" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
          <div class="space-y-1">
            <label class="text-xs font-bold text-gray-400 uppercase">Your Name</label>
            <input type="text" id="formName" required class="w-full px-4 py-3 rounded-lg bg-gray-50 border focus:border-romantic outline-none">
          </div>
          <div class="space-y-1">
            <label class="text-xs font-bold text-gray-400 uppercase">Email Address</label>
            <input type="email" id="formEmail" required class="w-full px-4 py-3 rounded-lg bg-gray-50 border focus:border-romantic outline-none">
          </div>
          <div class="space-y-1">
            <label class="text-xs font-bold text-gray-400 uppercase">Phone Number</label>
            <input type="tel" id="formPhone" required class="w-full px-4 py-3 rounded-lg bg-gray-50 border focus:border-romantic outline-none">
          </div>
        </div>
        <div class="space-y-1">
          <label class="text-xs font-bold text-gray-400 uppercase">Subject</label>
          <select id="formSubject" class="w-full px-4 py-3 rounded-lg bg-gray-50 border focus:border-romantic outline-none">
            <option>General Feedback</option>
            <option>Custom Book Inquiry</option>
            <option>Bulk Office Order</option>
          </select>
        </div>
        <div class="space-y-1">
          <label class="text-xs font-bold text-gray-400 uppercase">Message</label>
          <textarea id="formMessage" rows="5" required class="w-full px-4 py-3 rounded-lg bg-gray-50 border focus:border-romantic outline-none"></textarea>
        </div>
        <button type="submit" class="w-full bg-midnight text-white font-bold py-4 rounded-xl hover:bg-quill transition-all shadow-lg hover:shadow-xl">
          Submit
        </button>
      </form>
    </div>
  </div>
</main>

<?php include "footer.php"; ?>
