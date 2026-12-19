
  function checkStrength() {
    // ⚙ CHANGE 'pwd' to your password input's id
    let val   = document.getElementById('pwd').value
    let score = 0
    if (val.length >= 8)           score++
    if (/[A-Z]/.test(val))         score++
    if (/[0-9]/.test(val))         score++
    if (/[^a-zA-Z0-9]/.test(val)) score++

    let bar   = document.getElementById('strength-bar')
    let label = document.getElementById('strength-label')
    let levels = [
      { width: '25%',  color: '#e74c3c', text: 'Weak' },
      { width: '50%',  color: '#e67e22', text: 'Fair' },
      { width: '75%',  color: '#c4b926', text: 'Strong' },
        { width: '100%', color: '#2ecc71', text: 'Very Strong' }

     
    ]
    if (score === 0) { bar.style.width = '0'; label.textContent = ''; return }
    let l = levels[score - 1]
    bar.style.width      = l.width
    bar.style.background = l.color
    label.textContent    = l.text
    label.style.color    = l.color
}

