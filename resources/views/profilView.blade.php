<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya</title>
    <link href="{{ asset('css/profil.css') }}" rel="stylesheet">
</head>
<body>
    <button id="logoutBtn" class="logout-btn">Logout</button>

    <div class="container">
        <div class="bio-card">
            <button id="editBtn" class="edit-btn">✏️ Edit</button>

            <img id="foto" src="https://via.placeholder.com/120?text=No+Image" alt="Foto Profil" class="profile-pic">
            <h1><span id="nama"></span></h1>
            <h3 class="subtitle" id="email"></h3>
            <p class="bio-text" id="bio"></p>
            <p class="birth-text">Tanggal Lahir: <span id="tanggal_lahir"></span></p>

            <div class="project-section">
                <h3>Proyek Saya</h3>
                <button id="addProjectBtn" class="add-project-btn">+</button>
                <div class="project-list" id="projectList"></div>
            </div>
        </div>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Profil</h2>
            <form id="editForm" enctype="multipart/form-data">
                <label>Nama:</label>
                <input type="text" id="editNama" name="nama" required>

                <label>Email:</label>
                <input type="email" id="editEmail" name="email" required>

                <label>Bio:</label>
                <textarea id="editBio" name="bio"></textarea>

                <label>Tanggal Lahir:</label>
                <input type="date" id="editTanggal" name="tanggal_lahir">

                <label>Foto:</label>
                <input type="file" id="editFoto" name="foto" accept="image/*">

                <img id="previewFoto" src="" alt="Preview Foto" style="display:none; max-width:120px; margin-top:10px; border-radius:8px;">

                <button type="submit" class="save-btn">Simpan</button>
            </form>
        </div>
    </div>

    <div id="projectModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modalTitle">Tambah Proyek</h2>
            <form id="projectForm">
                <input type="hidden" id="projectId">
                <label>Nama Proyek:</label>
                <input type="text" id="projectName" name="nama_project" required>
                <label>Deskripsi:</label>
                <textarea id="projectDesc" name="deskripsi"></textarea>
                <button type="submit" class="save-btn">Simpan</button>
            </form>
        </div>
    </div>

    <script>
async function loadProfile() {
    const token = localStorage.getItem("access_token");
    if (!token) {
        window.location.href = "/login";
        return;
    }

    try {
        const response = await fetch("{{ url('/api/user/me') }}", {
            method: "GET",
            headers: {
                "Authorization": "Bearer " + token,
                "Accept": "application/json"
            }
        });

        if (response.ok) {
            const data = await response.json();
            const user = data.user;

            document.getElementById("nama").textContent = user.nama;
            document.getElementById("email").textContent = user.email;
            document.getElementById("bio").textContent = user.bio || "-";
            document.getElementById("tanggal_lahir").textContent = user.tanggal_lahir || "-";

            document.getElementById("editNama").value = user.nama;
            document.getElementById("editEmail").value = user.email;
            document.getElementById("editBio").value = user.bio || "";
            document.getElementById("editTanggal").value = user.tanggal_lahir || "";

            if (user.foto) {
                document.getElementById("foto").src = "/storage/" + user.foto;
            } else {
                document.getElementById("foto").src = "https://placehold.co/120x120?text=No+Image";
            }
        } else {
            localStorage.removeItem("access_token");
            window.location.href = "/login";
        }
    } catch (err) {
        console.error(err);
        window.location.href = "/login";
    }
}

async function loadProjects() {
    const token = localStorage.getItem("access_token");
    const projectList = document.getElementById("projectList");
    projectList.innerHTML = '';

    try {
        const response = await fetch("{{ url('/api/projects') }}", {
            method: "GET",
            headers: {
                "Authorization": "Bearer " + token,
                "Accept": "application/json"
            }
        });

        if (response.ok) {
            const data = await response.json();
            const projects = Array.isArray(data) ? data : (data.projects || data.data || []);

            if (projects.length === 0) {
                projectList.innerHTML = "<p>Tidak ada proyek.</p>";
                return;
            }

            projects.forEach(project => {
                const projectDiv = document.createElement("div");
                projectDiv.className = "project-item";
                projectDiv.innerHTML = `
                    <div class="project-title" onclick="toggleProjectDetails(${project.id})">
                        <span>${project.nama_project}</span>
                        <span class="dropdown-arrow">&#9660;</span>
                    </div>
                    <div class="project-details" id="project-details-${project.id}" style="display: none;">
                        <p>${project.deskripsi || 'Tidak ada deskripsi'}</p>
                        <button class="edit-project-btn" onclick="editProject(${project.id})">Update</button>
                        <button class="delete-project-btn" onclick="deleteProject(${project.id})">Delete</button>
                    </div>
                `;
                projectList.appendChild(projectDiv);
            });
        } else {
            projectList.innerHTML = "<p>Gagal memuat proyek.</p>";
        }
    } catch (err) {
        console.error(err);
        projectList.innerHTML = "<p>Error memuat proyek.</p>";
    }
}

function toggleProjectDetails(projectId) {
    const details = document.getElementById(`project-details-${projectId}`);
    const projectDiv = details.parentElement;
    const arrow = projectDiv.querySelector('.dropdown-arrow');
    
    if (details.style.display === 'block') {
        details.style.display = 'none';
        arrow.style.transform = 'rotate(0deg)';
    } else {
        details.style.display = 'block';
        arrow.style.transform = 'rotate(180deg)';
    }
}

async function editProject(projectId) {
    const token = localStorage.getItem("access_token");
    try {
        const response = await fetch(`{{ url('/api/projects') }}/${projectId}`, {
            method: "GET",
            headers: {
                "Authorization": "Bearer " + token,
                "Accept": "application/json"
            }
        });

        if (response.ok) {
            const project = await response.json();
            const modal = document.getElementById("projectModal");
            document.getElementById("modalTitle").textContent = "Edit Proyek";
            document.getElementById("projectId").value = project.id;
            document.getElementById("projectName").value = project.nama_project;
            document.getElementById("projectDesc").value = project.deskripsi || "";
            modal.style.display = "block";
        } else {
            console.error("Gagal memuat proyek. Status:", response.status);
            alert("Gagal memuat detail proyek.");
        }
    } catch (err) {
        console.error(err);
        alert("Terjadi kesalahan saat mengambil data proyek.");
    }
}

async function deleteProject(projectId) {
    if (confirm("Apakah Anda yakin ingin menghapus proyek ini?")) {
        const token = localStorage.getItem("access_token");
        try {
            const response = await fetch(`{{ url('/api/projects') }}/${projectId}`, {
                method: "DELETE",
                headers: {
                    "Authorization": "Bearer " + token,
                    "Accept": "application/json"
                }
            });

            if (response.ok) {
                alert("Proyek berhasil dihapus!");
                loadProjects();
            }
        } catch (err) {
            console.error(err);
            alert("Terjadi kesalahan.");
        }
    }
}

document.getElementById("logoutBtn").addEventListener("click", async () => {
    const token = localStorage.getItem("access_token");
    if (!token) {
        window.location.href = "/login";
        return;
    }

    try {
        await fetch("{{ url('/api/logout') }}", {
            method: "POST",
            headers: {
                "Authorization": "Bearer " + token,
                "Accept": "application/json"
            }
        });
    } catch (err) {
        console.error("Logout error:", err);
    } finally {
        localStorage.removeItem("access_token");
        window.location.href = "/login";
    }
});

const editModal = document.getElementById("editModal");
const editBtn = document.getElementById("editBtn");
const editModalCloseBtn = editModal.querySelector(".close");

editBtn.onclick = () => editModal.style.display = "block";
editModalCloseBtn.onclick = () => editModal.style.display = "none";
window.onclick = (event) => { if (event.target === editModal) editModal.style.display = "none"; };

document.getElementById("editFoto").addEventListener("change", (event) => {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById("previewFoto");
            preview.src = e.target.result;
            preview.style.display = "block";
        };
        reader.readAsDataURL(file);
    }
});

document.getElementById("editForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const token = localStorage.getItem("access_token");
    const formData = new FormData(e.target);
    
    try {
        const response = await fetch("{{ url('/api/user/update') }}", {
            method: "POST",
            headers: {
                "Authorization": "Bearer " + token
            },
            body: formData
        });

        if (response.ok) {
            alert("Profil berhasil diperbarui!");
            editModal.style.display = "none";
            loadProfile();
        } else {
            const errorData = await response.json();
            console.error("Gagal update profil:", errorData);
            alert("Gagal update profil: " + (errorData.message || "Terjadi kesalahan."));
        }
    } catch (err) {
        console.error("Terjadi kesalahan:", err);
        alert("Terjadi kesalahan.");
    }
});

const projectModal = document.getElementById("projectModal");
const projectModalCloseBtn = projectModal.querySelector(".close");
const addProjectBtn = document.getElementById("addProjectBtn");

addProjectBtn.onclick = () => {
    document.getElementById("modalTitle").textContent = "Tambah Proyek";
    document.getElementById("projectId").value = "";
    document.getElementById("projectName").value = "";
    document.getElementById("projectDesc").value = "";
    projectModal.style.display = "block";
};

projectModalCloseBtn.onclick = () => projectModal.style.display = "none";
window.onclick = (event) => { if (event.target === projectModal) projectModal.style.display = "none"; };

document.getElementById("projectForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const token = localStorage.getItem("access_token");
    const projectId = document.getElementById("projectId").value;

    const formData = new FormData();
    formData.append("nama_project", document.getElementById("projectName").value);
    formData.append("deskripsi", document.getElementById("projectDesc").value);
    
    let url = "{{ url('/api/projects') }}";
    let method = "POST"; 

    if (projectId) {
        url = `{{ url('/api/projects') }}/${projectId}`;
        formData.append("_method", "PUT"); 
    }

    try {
        const response = await fetch(url, {
            method: method,
            headers: {
                "Authorization": "Bearer " + token,
            },
            body: formData
        });

        if (response.ok) {
            alert("Proyek berhasil disimpan!");
            projectModal.style.display = "none";
            loadProjects();
        } else {
            const errorData = await response.json();
            console.error("Gagal menyimpan proyek:", errorData);
            alert("Gagal menyimpan proyek: " + (errorData.message || "Terjadi kesalahan."));
        }
    } catch (err) {
        console.error(err);
        alert("Terjadi kesalahan.");
    }
});

window.onload = () => {
    loadProfile();
    loadProjects();
};
</script>
