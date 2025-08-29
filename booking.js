// فعال‌سازی انتخاب نوع ویزیت و خدمات
document.querySelectorAll('.toggle-group').forEach(group => {
  group.addEventListener('click', function (e) {
    if (e.target.classList.contains('toggle-btn')) {
      group.querySelectorAll('.toggle-btn').forEach(btn => btn.classList.remove('active'));
      e.target.classList.add('active');
    }
  });
});

// تولید تاریخ‌های روزانه
const datesContainer = document.getElementById('dates-container');
let currentDate = new Date();

function formatDate(date) {
  const weekdays = ['یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنج‌شنبه', 'جمعه', 'شنبه'];
  const dayName = weekdays[date.getDay()];

  // تبدیل تاریخ میلادی به شمسی (فرمت فارسی)
  const persianDate = new Intl.DateTimeFormat('fa-IR', { year: 'numeric', month: '2-digit', day: '2-digit' }).format(date);

  return {
    label: dayName + ' ' + persianDate, // مثال: "سه‌شنبه ۱۴۰۴/۰۳/۱۶"
    isoDate: date.toISOString().split('T')[0] // فرمت yyyy-mm-dd برای فرستادن به سرور
  };
}

function generateDates(startDate) {
  datesContainer.innerHTML = '';
  for (let i = 0; i < 7; i++) {
    const tempDate = new Date(startDate);
    tempDate.setDate(tempDate.getDate() + i);

    const { label, isoDate } = formatDate(tempDate);

    const dateEl = document.createElement('div');
    dateEl.classList.add('date-item');
    if (i === 0) dateEl.classList.add('active');

    dateEl.innerHTML = `<div>${label}</div>`;
    dateEl.dataset.date = isoDate; // ذخیره تاریخ برای استفاده در fetch

    dateEl.addEventListener('click', () => {
      document.querySelectorAll('.date-item').forEach(d => d.classList.remove('active'));
      dateEl.classList.add('active');

      fetchBookedTimes(isoDate);
    });

    datesContainer.appendChild(dateEl);
  }
}

// ساعت‌های ثابت برای انتخاب
const sampleTimes = [
  '09:00', '09:30', '10:00', '10:30',
  '11:00', '11:30', '12:00', '12:30',
  '13:00', '13:30', '14:00', '17:00',
  '17:30', '18:00', '18:30', '19:00',
  '19:30', '20:00', '20:30', '21:00'
];

const timeSlotsContainer = document.getElementById('time-slots');

function renderTimeSlots(slots = []) {
  timeSlotsContainer.innerHTML = '';

  slots.forEach(({ time, status }) => {
    const slot = document.createElement('div');
    slot.classList.add('time-slot');
    slot.innerText = time;

    if (status === 1) {
      slot.classList.add('booked');
      slot.style.pointerEvents = 'none';
      slot.style.opacity = '0.5';
    }

    slot.addEventListener('click', () => {
      if (slot.classList.contains('booked')) return;
      document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
      slot.classList.add('selected');
    });

    timeSlotsContainer.appendChild(slot);
  });
}

// دریافت نوبت‌های رزرو شده از سرور بر اساس تاریخ
function fetchBookedTimes(date) {
  fetch(`get_appointments.php?date=${encodeURIComponent(date)}`)
    .then(res => res.json())
    .then(data => {
      if (data.status === 'success') {
        renderTimeSlots(data.slots);
      } else {
        renderTimeSlots([]);
      }
    })
    .catch(() => {
      renderTimeSlots([]);
    });
}

// پیمایش تاریخ‌ها
document.getElementById('prev-date').addEventListener('click', () => {
  currentDate.setDate(currentDate.getDate() - 7);
  generateDates(currentDate);

  const activeDate = document.querySelector('.date-item.active')?.dataset.date;
  if (activeDate) fetchBookedTimes(activeDate);
});

document.getElementById('next-date').addEventListener('click', () => {
  currentDate.setDate(currentDate.getDate() + 7);
  generateDates(currentDate);

  const activeDate = document.querySelector('.date-item.active')?.dataset.date;
  if (activeDate) fetchBookedTimes(activeDate);
});

// تولید اولیه تاریخ‌ها و نوبت‌ها
generateDates(currentDate);
const initialDate = document.querySelector('.date-item.active')?.dataset.date;
if (initialDate) fetchBookedTimes(initialDate);

// ارسال فرم به صفحه ثبت نهایی
document.getElementById('submit-btn').addEventListener('click', () => {
  const visitType = document.querySelector('#visit-type .active')?.innerText || '';
  const serviceType = document.querySelector('#service-type .active')?.innerText || '';
  const selectedDate = document.querySelector('.date-item.active')?.dataset.date || '';
  const selectedTime = document.querySelector('.time-slot.selected')?.innerText || '';

  if (!visitType || !serviceType || !selectedDate || !selectedTime) {
    alert('لطفاً نوع ویزیت، نوع خدمت، تاریخ و ساعت را انتخاب کنید.');
    return;
  }

  const urlParams = new URLSearchParams({
    visit_type: visitType,
    service_type: serviceType,
    selected_date: selectedDate,
    selected_time: selectedTime
  });

  window.location.href = `final_form.html?${urlParams.toString()}`;
});
