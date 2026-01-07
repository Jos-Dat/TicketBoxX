window.selectedSeats = []
window.seatMeta = {}
let countdownEngine = null

const ownerKey = 'user:' + window.AUTH_USER_ID

window.initSeatmap = async function (eventId) {
  listenRealtime(eventId)

  const seats = await fetch(`/api/events/${eventId}/seats`).then(r => r.json())

  seats.forEach(seat => {
    window.seatMeta[seat.seatId] = seat

    const el = document.getElementById(seat.seatId)
    if (!el) return

    paintSeat(el, seat.status, seat.held_by)
    attachTooltip(el, seat)

    if (seat.status === 'hold' && seat.held_by === ownerKey) {
      window.selectedSeats.push({
        seatId: seat.seatId,
        price: seat.price,
        expires_at: seat.hold_expire_at,
        hold_token: seat.hold_token
      })
    }

    el.addEventListener('click', async e => {
      e.preventDefault()

      if (window.seatMeta[seat.seatId].status === 'sold') {
        alert('Ghế này đã được mua')
        return
      }

      if (isSelectedByMe(seat.seatId)) {
        await releaseSeat(eventId, seat.seatId, el)
      } else if (window.seatMeta[seat.seatId].status === 'available') {
        await holdSeat(eventId, seat.seatId, el)
      } else {
        alert('Ghế đang được người khác giữ')
      }
    })
  })

  renderSelectedSeats()
  updateCountdownUI()
  startCountdowns()

}

async function holdSeat(eventId, seatId, el) {
  const res = await fetch(`/events/${eventId}/seats/${seatId}/hold`, {
    method: 'POST',
    headers: {
      'Accept': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    },
    credentials: 'same-origin'
  })

  if (!res.ok) {
    const text = await res.text()
    console.error(text)
    alert('Không giữ được ghế')
    return
  }
  
  const data = await res.json()

  window.seatMeta[seatId].status = 'hold'
  window.seatMeta[seatId].held_by = ownerKey
  window.seatMeta[seatId].hold_token = data.hold_token

  window.selectedSeats.push({
    seatId,
    price: window.seatMeta[seatId].price,
    expires_at: data.expires_at,
    hold_token: data.hold_token
  })
  

  paintSeat(el, 'hold', ownerKey)
  renderSelectedSeats()
}

async function releaseSeat(eventId, seatId, el) {
  await fetch(`/events/${eventId}/seats/${seatId}/release`, {
    method: 'POST',
    headers: {
      'Accept': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    },
    credentials: 'same-origin'
  })

  window.selectedSeats = window.selectedSeats.filter(s => s.seatId !== seatId)
  window.seatMeta[seatId].status = 'available'
  window.seatMeta[seatId].held_by = null

  paintSeat(el, 'available')
  renderSelectedSeats()
}

function listenRealtime(eventId) {
  window.Echo
    .channel(`event.${eventId}`)
    .listen('.seat.updated', e => {
      const el = document.getElementById(e.seatId)
      if (!el) return

      window.seatMeta[e.seatId].status = e.status
      window.seatMeta[e.seatId].held_by = e.held_by ?? null

      if (e.status === 'available' || (e.status === 'hold' && e.held_by !== ownerKey))
      {
        window.selectedSeats = window.selectedSeats.filter(s => s.seatId !== e.seatId)
        renderSelectedSeats()
      }

      paintSeat(el, e.status, e.held_by)
    })
}
function handleLogout() {
  window.selectedSeats = []
  window.seatMeta = {}

  if (countdownEngine) {
    clearInterval(countdownEngine)
    countdownEngine = null
  }
  localStorage.clear()
}

function isSelectedByMe(seatId) {
  return window.selectedSeats.some(s => s.seatId === seatId)
}

function renderSelectedSeats() {
  const ul = document.getElementById('selectedList')
  ul.innerHTML = ''

  let total = 0
  const now = new Date()

  window.selectedSeats.forEach(s => {

      total += s.price
      ul.innerHTML += `
      <li class="flex justify-between border p-2 rounded">
        <span>${s.seatId}</span>
        <span>${s.price.toLocaleString()} đ</span>
        <span 
          class="text-yellow-600"
          data-seat="${s.seatId}">
          --:--
        </span>
      </li>`
  })

  document.getElementById('totalPrice').innerText =
    total.toLocaleString() + ' đ'
}


function startCountdowns() {
  if (countdownEngine) return

  countdownEngine = setInterval(() => {
    const now = new Date()
    let changed = false

    window.selectedSeats.forEach(s => {
      const diff = new Date(s.expires_at) - now

      //frontend tự nhả UI
      if (diff <= 0) {
        const el = document.getElementById(s.seatId)
        if (el) paintSeat(el, 'available')

        window.seatMeta[s.seatId].status = 'available'
        window.seatMeta[s.seatId].held_by = null
        changed = true
      }
    })

    if (changed) {
      window.selectedSeats =window.selectedSeats.filter(
        s => new Date(s.expires_at) - now > 0
      )
      renderSelectedSeats()
    } else {
      // chỉ update lại time
      updateCountdownUI()
    }
  }, 1000)
}
function updateCountdownUI() {
  const now = new Date()

  window.selectedSeats.forEach(s => {
    const diff = new Date(s.expires_at) - now
    const el = document.querySelector(`[data-seat="${s.seatId}"]`)
    if (!el) return

    if (diff <= 0) {
      el.innerText = '0:00'
      return
    }

    const m = Math.floor(diff / 60000)
    const sec = Math.floor((diff % 60000) / 1000)
    el.innerText = `${m}:${sec.toString().padStart(2, '0')}`
  })
}

function paintSeat(el, status, heldBy = null) {
  if (status === 'hold') {
    el.style.fill = heldBy === ownerKey ? '#facc15' : '#9ca3af'
    el.style.cursor = 'not-allowed'
  } else if (status === 'sold') {
    el.style.fill = '#ef4444'
    el.style.cursor = 'not-allowed'
  } else {
    el.style.fill = ''
    el.style.cursor = 'pointer'
  }
}

/* ================= TOOLTIP ================= */

const tooltip = document.createElement('div')
tooltip.className = 'seat-tooltip'
tooltip.style.display = 'none'
document.body.appendChild(tooltip)

function attachTooltip(el, seat) {
  el.addEventListener('mouseenter', () => {

    if (seat.status === 'sold') {
      tooltip.innerHTML = `
        <div><b>Ghế:</b> ${seat.seatId}</div>
        <div class="text-pink-400 font-semibold">Ghế này đã được mua</div>
      `
    } else if (seat.status === 'hold') {
      tooltip.innerHTML = `
        <div><b>Ghế:</b> ${seat.seatId}</div>
        <div class="text-yellow-400">Đang được giữ</div>
      `
    } else {
      tooltip.innerHTML = `
        <div><b>Ghế:</b> ${seat.seatId}</div>
        <div><b>Giá:</b> ${seat.price.toLocaleString()} đ</div>
      `
    }
    tooltip.style.display = 'block'
  })
  el.addEventListener('mousemove', e => {
    tooltip.style.left = e.pageX + 12 + 'px'
    tooltip.style.top = e.pageY + 12 + 'px'
  })

  el.addEventListener('mouseleave', () => {
    tooltip.style.display = 'none'
  })
}

const payBtn = document.getElementById('payBtn')
if (payBtn) {
  payBtn.addEventListener('click', async () => {

    if (window.selectedSeats.length === 0) {
      alert('Chưa chọn ghế')
      return
    }

    const res = await fetch(`/events/${window.EVENT_ID}/checkout`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document
          .querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({
        event_id: window.EVENT_ID,
        seats: window.selectedSeats.map(s => ({
          seat_code: s.seatId,
          hold_token: s.hold_token
        }))
      })
    })

    if (!res.ok) {
      alert('Checkout failed')
      return
    }
    const data = await res.json()

    window.location.href = data.redirect
  })

}