let selectedSlot = null;
let currentServiceContext = '';
async function checkAvailabilityAndAct(ctx) {
  currentServiceContext = ctx;
  showToast('Checking availability...');
  try {
    const res = await fetch(getApiBase() + '/api/availability.php');
    const data = await res.json();
    if (data.available) {
      window.open('https://meet.google.com/abc-defg-hij', '_blank');
      showToast('Technician available! Opening Meet.');
    } else {
      openMeetScheduleModal(data.nextSlots || ['10:00','11:00','12:00','14:00','15:00','16:00']);
    }
  } catch (e) {
    showToast('Could not reach server. Opening Meet anyway.');
    window.open('https://meet.google.com/abc-defg-hij', '_blank');
  }
}
function openMeetScheduleModal(slots) {
  const modal = document.getElementById('meetScheduleModal');
  modal.classList.remove('hidden');
  const container = document.getElementById('slotContainer');
  container.innerHTML = '';
  slots.forEach(s => {
    const btn = document.createElement('button');
    btn.className = 'slot-btn';
    btn.textContent = s;
    btn.onclick = () => selectSlot(s, btn);
    container.appendChild(btn);
  });
  document.getElementById('scheduleConfirmBtn').style.display = 'none';
  document.getElementById('scheduleConfirmation').style.display = 'none';
  selectedSlot = null;
}
function selectSlot(slot, btn) {
  document.querySelectorAll('.slot-btn').forEach(b => b.style.borderColor = 'rgba(255,255,255,0.1)');
  btn.style.borderColor = 'var(--accent)';
  selectedSlot = slot;
  document.getElementById('scheduleConfirmBtn').style.display = 'inline-flex';
}
function confirmSchedule() {
  if (!selectedSlot) return;
  document.getElementById('scheduleConfirmBtn').style.display = 'none';
  document.getElementById('scheduleConfirmation').style.display = 'block';
  document.getElementById('meetModalMsg').textContent = 'Meeting scheduled for today at ' + selectedSlot;
  document.getElementById('sendReminderBtn').onclick = () => {
    const meet = 'https://meet.google.com/abc-defg-hij';
    const msg = encodeURIComponent('Reminder: Your WiFi support meeting is at ' + selectedSlot + '. Join: ' + meet);
    window.open('https://wa.me/923001234567?text=' + msg, '_blank');
  };
}
function closeMeetModal() {
  document.getElementById('meetScheduleModal').classList.add('hidden');
}