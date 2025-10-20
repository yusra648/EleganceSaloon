{{-- resources/views/staff/dashboard.blade.php --}}
@extends('template.layout')
<x-layout.user>
  <x-slot:title>Staff Dashboard</x-slot:title>
  <x-user.navbar />

  <section class="min-h-screen pt-24 px-6 text-white bg-[#0B0C23]">
    <div class="max-w-5xl mx-auto">

      <h1 class="text-3xl font-bold text-[#C6BFEE] mb-6">✂️ Staff Dashboard</h1>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white bg-opacity-5 backdrop-blur-md rounded-2xl p-6 shadow-xl">
          <h2 class="text-lg font-semibold mb-2 text-[#A95B95]">Today's Appointments</h2>
          <p class="text-2xl font-bold">5</p>
        </div>
        <div class="bg-white bg-opacity-5 backdrop-blur-md rounded-2xl p-6 shadow-xl">
          <h2 class="text-lg font-semibold mb-2 text-[#A95B95]">Assigned Services</h2>
          <p class="text-2xl font-bold">Haircut, Massage</p>
        </div>
      </div>

      <div class="bg-white bg-opacity-5 backdrop-blur-md rounded-2xl p-6 shadow-xl">
        <h3 class="text-xl font-semibold mb-4 text-[#DAD8E9]">Today’s Schedule</h3>
        <ul class="divide-y divide-white divide-opacity-10">
          <li class="py-2 flex justify-between">
            <span>10:00 AM</span><span>Haircut - Usman</span>
          </li>
          <li class="py-2 flex justify-between">
            <span>12:30 PM</span><span>Massage - Ayesha</span>
          </li>
        </ul>
      </div>

    </div>
  </section>
</x-layout.user>
