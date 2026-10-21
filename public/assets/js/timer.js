document.addEventListener('DOMContentLoaded', () => {
    const subjectSelect = document.getElementById('timer-subject');
    const notesInput = document.getElementById('timer-notes');
    const display = document.getElementById('timer-display');
    const btnStart = document.getElementById('btn-start');
    const btnStop = document.getElementById('btn-stop');
    
    if(!display) return; // Só executa se os elementos do timer existirem

    let timerInterval;

    function formatTime(ms) {
        const totalSeconds = Math.floor(ms / 1000);
        const hours = String(Math.floor(totalSeconds / 3600)).padStart(2, '0');
        const minutes = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, '0');
        const seconds = String(totalSeconds % 60).padStart(2, '0');
        return `${hours}:${minutes}:${seconds}`;
    }

    function updateDisplay() {
        const sessionData = JSON.parse(localStorage.getItem('kairos_active_session'));
        if (sessionData && sessionData.start_time) {
            display.textContent = formatTime(Date.now() - sessionData.start_time);
        }
    }

    function restoreSession() {
        const sessionData = JSON.parse(localStorage.getItem('kairos_active_session'));
        if (sessionData && sessionData.start_time) {
            subjectSelect.value = sessionData.subject_id;
            subjectSelect.disabled = true;
            if (notesInput && sessionData.notes) {
                notesInput.value = sessionData.notes;
            }
            btnStart.classList.add('hidden');
            btnStop.classList.remove('hidden');
            updateDisplay();
            timerInterval = setInterval(updateDisplay, 1000);
        }
    }

    btnStart.addEventListener('click', () => {
        if (!subjectSelect.value) return alert('Selecione uma disciplina.');
        localStorage.setItem('kairos_active_session', JSON.stringify({
            subject_id: subjectSelect.value,
            notes: notesInput ? notesInput.value : '',
            start_time: Date.now()
        }));
        subjectSelect.disabled = true;
        btnStart.classList.add('hidden');
        btnStop.classList.remove('hidden');
        timerInterval = setInterval(updateDisplay, 1000);
    });

    btnStop.addEventListener('click', async () => {
        const sessionData = JSON.parse(localStorage.getItem('kairos_active_session'));
        if (!sessionData) return;

        clearInterval(timerInterval);
        const durationMinutes = Math.floor((Date.now() - sessionData.start_time) / 60000);
        const notes = notesInput ? notesInput.value : (sessionData.notes || null);
        btnStop.disabled = true;
        btnStop.textContent = "Salvando...";

        try {
            const response = await fetch('/session/stop', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({
                    subject_id: sessionData.subject_id,
                    duration_minutes: durationMinutes > 0 ? durationMinutes : 1,
                    notes: notes
                })
            });
            if (response.ok) {
                localStorage.removeItem('kairos_active_session');
                window.location.reload();
            } else alert('Erro no servidor.');
        } catch (e) {
            alert('Erro de conexão.');
            btnStop.disabled = false;
        }
    });

    restoreSession();
});
