/* ---------- CSV PARSER ---------- */
function parseCSVRow(row) {
  const result = [];
  let current = "";
  let insideQuotes = false;

  for (let i = 0; i < row.length; i++) {
    const char = row[i];
    if (char === '"' && row[i + 1] === '"') {
      current += '"';
      i++;
    } else if (char === '"') {
      insideQuotes = !insideQuotes;
    } else if (char === ',' && !insideQuotes) {
      result.push(current.trim());
      current = "";
    } else {
      current += char;
    }
  }
  result.push(current.trim());
  return result;
}

/* ---------- SCROLLING LINKS (AI SHEET) ---------- */
const aiSheetURL =
  'https://docs.google.com/spreadsheets/d/e/2PACX-1vSfwHMQc0VmmH0zfChg_NdEyCi2ZsBg0htZhRjz70VoGlHKbxNLO04x76ONOKn5iTxZIEWm6zIm7aL_/pub?output=csv';

fetch(aiSheetURL)
  .then(response => response.text())
  .then(data => {
    const rows = data.split('\n');
    const scrollContent = document.getElementById('scroll-content');
    scrollContent.innerHTML = '';

    rows.forEach((row, index) => {
      if (index === 0) return;
      const cols = parseCSVRow(row);
      const name = cols[0];
      const link = cols[1];

      if (name && link) {
        const a = document.createElement('a');
        a.href = link.trim();
        a.textContent = name.trim();
        a.target = "_blank";
        scrollContent.appendChild(a);
      }
    });
  })
  .catch(err => console.error('Error loading AI links:', err));

/* ---------- EVENT CARDS (EVENT SHEET) ---------- */
const eventSheetURL =
  'https://docs.google.com/spreadsheets/d/e/2PACX-1vTCJwOG1vLtOrQttoqVXwPJG8YlBK-FbgA1KF9-4vVDIGE7_Uqse-I1n4HwxpgolQRRQSYm8AV00pvz/pub?output=csv';

fetch(eventSheetURL)
  .then(response => response.text())
  .then(data => {
    const rows = data.split('\n');
    const eventsContainer = document.getElementById('eventsContainer');

    rows.forEach((row, index) => {
      if (index === 0) return;
      const cols = parseCSVRow(row);
      const [eventName, about, date, location, organiser, type1, type2, p1, p2, p3, p4] = cols;

      if (eventName) {
        const card = document.createElement('div');
        card.className = 'event-card';

        const title = document.createElement('h3');
        title.textContent = eventName;
        card.appendChild(title);

        if (type1 || type2) {
          const typeContainer = document.createElement('div');
          typeContainer.className = 'event-type-container';
          if (type1) {
            const t1 = document.createElement('div');
            t1.className = 'event-type';
            t1.textContent = type1;
            typeContainer.appendChild(t1);
          }
          if (type2) {
            const t2 = document.createElement('div');
            t2.className = 'event-type';
            t2.textContent = type2;
            typeContainer.appendChild(t2);
          }
          card.appendChild(typeContainer);
        }

        // Image carousel (inside card)
        const photos = [p1, p2, p3, p4].filter(p => p && p.trim() !== "");
        if (photos.length > 0) {
          const carousel = document.createElement('div');
          carousel.className = 'carousel';
          photos.forEach((p, i) => {
            const img = document.createElement('img');
            img.src = p.trim();
            if (i === 0) img.classList.add('active');
            carousel.appendChild(img);
          });

          const prevBtn = document.createElement('button');
          prevBtn.textContent = '<';
          prevBtn.className = 'prev';
          const nextBtn = document.createElement('button');
          nextBtn.textContent = '>';
          nextBtn.className = 'next';
          carousel.appendChild(prevBtn);
          carousel.appendChild(nextBtn);
          card.appendChild(carousel);

          let currentIndex = 0;
          const images = carousel.querySelectorAll('img');
          function showImage(i) {
            images.forEach(img => img.classList.remove('active'));
            images[i].classList.add('active');
          }
          prevBtn.addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            showImage(currentIndex);
          });
          nextBtn.addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % images.length;
            showImage(currentIndex);
          });
          setInterval(() => {
            currentIndex = (currentIndex + 1) % images.length;
            showImage(currentIndex);
          }, 5000);
        }

        const details = document.createElement('div');
        details.className = 'event-details';
        if (about) details.innerHTML += `<p class="event-about"><strong>About:</strong> ${about}</p>`;
        if (date) details.innerHTML += `<p class="event-date"><strong>Date:</strong> ${date}</p>`;
        if (location) details.innerHTML += `<p class="event-location"><strong>Location:</strong> ${location}</p>`;
        if (organiser) details.innerHTML += `<p class="event-organiser"><strong>Organiser:</strong> ${organiser}</p>`;

        card.appendChild(details);
        eventsContainer.appendChild(card);
      }
    });
  })
  .catch(err => console.error('Error loading Events:', err));
