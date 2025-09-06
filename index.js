document.querySelectorAll(".subject").forEach(subject => {
  subject.addEventListener("click", function (e) {
    e.preventDefault(); // prevent default anchor behavior

    const subjectId = this.getAttribute("data-subject-id");
    // Redirect to class.html with the selected subject id
    window.location.href = `class.html?subject_id=${subjectId}`;
  });
});

//calender

  const calendarDiv = document.getElementById('calendar');
const lastMarkedSpan = document.getElementById('lastMarked');
const streakCountSpan = document.getElementById('streakCount');

const today = new Date();
const yyyy = today.getFullYear();
const mm = today.getMonth(); // 0-indexed
const dd = today.getDate();

let attendance = JSON.parse(localStorage.getItem('attendance') || '{}');

function formatDate(date) {
  const year = date.getUTCFullYear();
  const month = String(date.getUTCMonth() + 1).padStart(2, '0');
  const day = String(date.getUTCDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
}

function generateCalendar() {
  calendarDiv.innerHTML = '';

  const startOfMonth = new Date(yyyy, mm, 1);
  const endOfMonth = new Date(yyyy, mm + 1, 0);
  const startDay = startOfMonth.getDay(); // 0 = Sunday
  const totalDays = endOfMonth.getDate();

  // Weekday labels
  const weekdays = ['S','M','T','W','T','F','S'];
  weekdays.forEach(day => {
    const d = document.createElement('div');
    d.innerHTML = `<strong>${day}</strong>`;
    d.className = "text-center text-secondary";
    calendarDiv.appendChild(d);
  });

  // Padding empty cells
  for (let i = 0; i < startDay; i++) {
    const empty = document.createElement('div');
    calendarDiv.appendChild(empty);
  }

  // Days of the month
  for (let i = 1; i <= totalDays; i++) {
    const dateObj = new Date(yyyy, mm, i);
    const key = formatDate(dateObj);

    const day = document.createElement('div');
    day.className = 'text-center p-1 border rounded';
    day.style.cursor = 'pointer';
    day.innerText = i;

    // Highlight today
    if (i === dd) {
      day.classList.add('today');
    }

    // Marked attendance days
    if (attendance[key]) {
      day.classList.add('bg-success', 'text-white');
    }

    // Toggle attendance on click
    day.addEventListener('click', () => {
      if (attendance[key]) {
        delete attendance[key];
      } else {
        attendance[key] = true;
      }
      localStorage.setItem('attendance', JSON.stringify(attendance));
      generateCalendar();
    });

    calendarDiv.appendChild(day);
  }

  updateStats();
}

function updateStats() {
  const dates = Object.keys(attendance).sort();

  if (dates.length > 0) {
    lastMarkedSpan.innerText = dates[dates.length - 1];
  } else {
    lastMarkedSpan.innerText = 'None';
  }

  // Calculate consecutive streak backward from today
  let streak = 0;
  let dayCheck = new Date();

  while (true) {
    const key = formatDate(dayCheck);
    // console.log('Checking', key, 'marked?', attendance[key]);
    if (attendance[key]) {
      streak++;
      dayCheck.setDate(dayCheck.getDate() - 1);
    } else {
      break;
    }
  }

  streakCountSpan.innerText = streak;
  // console.log('Current streak:', streak);
}

generateCalendar();


