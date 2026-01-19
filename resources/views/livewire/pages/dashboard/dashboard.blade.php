<div>
    <div class="flex justify-between p-6 font-semibold">
        <h2 class="text-3xl">{{$title}}</h2>
    </div>

    <div class="flex flex-col gap-2 px-6">
        <div class="flex flex-col md:flex-row max-h-60 gap-2 overflow-auto">
            <p class="flex-1 flex flex-col items-center bg-white text-slate-700 font-semibold p-2 text-xl rounded text-nowrap">
                <span>
                    <i class="bi bi-people-fill"></i> Total Clientes
                </span>
                <span>150</span>
            </p>
            <p class="flex-1 flex flex-col items-center bg-white text-slate-700 font-semibold p-2 text-xl rounded text-nowrap">
                <span>
                    <i class="bi bi-people-fill"></i> Total Clientes
                </span>
                <span>150</span>
            </p>
            <p class="flex-1 flex flex-col items-center bg-white text-slate-700 font-semibold p-2 text-xl rounded text-nowrap">
                <span>
                    <i class="bi bi-people-fill"></i> Total Clientes
                </span>
                <span>150</span>
            </p>
            <p class="flex-1 flex flex-col items-center bg-white text-slate-700 font-semibold p-2 text-xl rounded text-nowrap">
                <span>
                    <i class="bi bi-people-fill"></i> Total Clientes
                </span>
                <span>150</span>
            </p>
        </div>

        <div class="bg-white flex justify-center rounded">
            <div class="md:w-8/12">
                <canvas id="myChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  const ctx = document.getElementById('myChart');

  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
      datasets: [{
        label: '# of Votes',
        data: [12, 19, 3, 5, 2, 3, 19, 3, 5, 2, 3, 19, 3, 5, 2, 3],
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>