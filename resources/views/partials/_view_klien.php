            <!-- Section: Klien / Internal Company -->
            <div id="viewKlien" class="view-section">
                <div class="content-card">
                    <div class="section-header">
                        <h3 style="font-size: 16px; color: var(--secondary-color);">Informasi Perusahaan (Single-Tenant Internal)</h3>
                        <button class="btn-add" onclick="selectClient(1, 'Perusahaan Internal', 'Internal')">
                            <i class="fas fa-external-link-alt"></i> Buka Workspace Payroll
                        </button>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Perusahaan</th>
                                    <th>Sektor</th>
                                    <th>NPWP</th>
                                    <th>NIB</th>
                                    <th>Tanggal Berdiri</th>
                                    <th>Alamat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabelKlienBody">
                                <!-- Data injected by app.js -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
