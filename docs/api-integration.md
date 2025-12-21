# Dokumentasi Integrasi API dengan React Frontend

## Daftar Isi
1. [Prinsip Kerja API](#prinsip-kerja-api)
2. [Struktur Endpoint](#struktur-endpoint)
3. [Format Request & Response](#format-request--response)
4. [Setup React untuk Konsumsi API](#setup-react-untuk-konsumsi-api)
5. [Contoh Implementasi](#contoh-implementasi)
6. [Error Handling](#error-handling)
7. [Best Practices](#best-practices)

---

## Prinsip Kerja API

### 1. Arsitektur RESTful API

API ini menggunakan arsitektur **REST (Representational State Transfer)** yang mengikuti standar HTTP methods:

- **GET**: Mengambil data (read)
- **POST**: Membuat data baru (create)
- **PUT/PATCH**: Memperbarui data (update)
- **DELETE**: Menghapus data (delete)

### 2. Base URL

Semua endpoint API memiliki base URL dengan prefix `/api`:

```
http://localhost:8000/api
```

Atau untuk production:
```
https://yourdomain.com/api
```

### 3. Routing Laravel

API routes didefinisikan di `routes/api.php` menggunakan Laravel Route Model Binding:

```24:26:routes/api.php
Route::apiResource('principles', PrincipleController::class);
Route::get('teams/active', [TeamController::class, 'active'])->name('teams.active');
Route::apiResource('teams', TeamController::class);
```

**Penjelasan:**
- `apiResource()` secara otomatis membuat 5 route standar RESTful (index, store, show, update, destroy)
- Route custom seperti `teams/active` dapat ditambahkan sesuai kebutuhan

### 4. Controller Pattern

Setiap resource memiliki Controller yang menangani logika bisnis:

```12:25:app/Http/Controllers/Api/PrincipleController.php
class PrincipleController extends Controller
{
    /**
     * GET /principles
     * Urutkan berdasarkan sort_order untuk konsistensi tampilan.
     */
    public function index(): JsonResponse
    {
        $principles = Principle::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return $this->successResponse($principles, 'Daftar principle berhasil diambil.');
    }
```

**Alur Kerja:**
1. Request masuk ke route → Controller method
2. Controller melakukan validasi & sanitasi data
3. Controller berinteraksi dengan Model (database)
4. Controller mengembalikan response JSON

### 5. Response Format

API menggunakan format response yang konsisten:

**Success Response (PrincipleController):**
```json
{
    "success": true,
    "message": "Daftar principle berhasil diambil.",
    "data": [...]
}
```

**Success Response (TeamController):**
```json
[
    {
        "id": 1,
        "name": "...",
        "position": "...",
        ...
    }
]
```

---

## Struktur Endpoint

### Principles API

#### 1. GET /api/principles
Mengambil semua principles yang diurutkan berdasarkan `sort_order`.

**Request:**
```http
GET /api/principles
```

**Response:**
```json
{
    "success": true,
    "message": "Daftar principle berhasil diambil.",
    "data": [
        {
            "id": 1,
            "title": "Customer First",
            "image_url": "https://example.com/image.jpg",
            "icon_svg": "<svg>...</svg>",
            "description": "Description here",
            "is_active": true,
            "sort_order": 1,
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z"
        }
    ]
}
```

#### 2. GET /api/principles/{id}
Mengambil detail satu principle.

**Request:**
```http
GET /api/principles/1
```

**Response:**
```json
{
    "success": true,
    "message": "Detail principle berhasil diambil.",
    "data": {
        "id": 1,
        "title": "Customer First",
        ...
    }
}
```

#### 3. POST /api/principles
Membuat principle baru.

**Request:**
```http
POST /api/principles
Content-Type: application/json

{
    "title": "New Principle",
    "image_url": "https://example.com/image.jpg",
    "icon_svg": "<svg>...</svg>",
    "description": "Description",
    "is_active": true,
    "sort_order": 1
}
```

**Validasi:**
- `title`: required, string, max:255, unique
- `image_url`: required, url, max:2048
- `icon_svg`: nullable, string
- `description`: nullable, string
- `is_active`: optional, boolean
- `sort_order`: optional, integer, min:0

**Response:**
```json
{
    "success": true,
    "message": "Principle berhasil dibuat.",
    "data": {
        "id": 2,
        "title": "New Principle",
        ...
    }
}
```
Status Code: `201 Created`

#### 4. PUT/PATCH /api/principles/{id}
Memperbarui principle.

**Request:**
```http
PUT /api/principles/1
Content-Type: application/json

{
    "title": "Updated Principle",
    "is_active": false
}
```

**Response:**
```json
{
    "success": true,
    "message": "Principle berhasil diperbarui.",
    "data": {
        "id": 1,
        "title": "Updated Principle",
        ...
    }
}
```

#### 5. DELETE /api/principles/{id}
Menghapus principle.

**Request:**
```http
DELETE /api/principles/1
```

**Response:**
```json
{
    "success": true,
    "message": "Principle berhasil dihapus.",
    "data": null
}
```

---

### Teams API

#### 1. GET /api/teams
Mengambil semua teams.

**Request:**
```http
GET /api/teams
```

**Response:**
```json
[
    {
        "id": 1,
        "name": "John Doe",
        "position": "CEO",
        "location": "Jakarta",
        "image_url": "storage/teams/image.jpg",
        "image_full_url": "http://localhost:8000/storage/teams/image.jpg",
        "is_active": true,
        "sort_order": 1,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
    }
]
```

#### 2. GET /api/teams/active
Mengambil hanya teams yang aktif (`is_active = true`).

**Request:**
```http
GET /api/teams/active
```

**Response:**
```json
[
    {
        "id": 1,
        "name": "John Doe",
        ...
    }
]
```

#### 3. GET /api/teams/{id}
Mengambil detail satu team.

**Request:**
```http
GET /api/teams/1
```

#### 4. POST /api/teams
Membuat team baru.

**Request:**
```http
POST /api/teams
Content-Type: application/json

{
    "name": "Jane Doe",
    "position": "CTO",
    "location": "Bandung",
    "image_url": "storage/teams/jane.jpg",
    "is_active": true,
    "sort_order": 2
}
```

**Validasi:**
- `name`: required, string, max:255
- `position`: required, string, max:255
- `location`: required, string, max:255
- `image_url`: required, string, max:2048
- `is_active`: optional, boolean (default: true)
- `sort_order`: optional, integer (default: 0)

**Response:**
```json
{
    "id": 2,
    "name": "Jane Doe",
    ...
}
```
Status Code: `201 Created`

#### 5. PUT/PATCH /api/teams/{id}
Memperbarui team.

**Request:**
```http
PUT /api/teams/1
Content-Type: application/json

{
    "name": "Updated Name",
    "is_active": false
}
```

#### 6. DELETE /api/teams/{id}
Menghapus team.

**Request:**
```http
DELETE /api/teams/1
```

**Response:**
```json
{
    "message": "Team deleted"
}
```

---

## Format Request & Response

### Request Headers

Untuk semua request, sertakan header berikut:

```http
Content-Type: application/json
Accept: application/json
```

Jika menggunakan autentikasi (Sanctum):
```http
Authorization: Bearer {token}
```

### Response Status Codes

- `200 OK`: Request berhasil
- `201 Created`: Resource berhasil dibuat
- `400 Bad Request`: Validasi gagal atau request tidak valid
- `401 Unauthorized`: Tidak terautentikasi
- `403 Forbidden`: Tidak memiliki izin
- `404 Not Found`: Resource tidak ditemukan
- `422 Unprocessable Entity`: Validasi error
- `500 Internal Server Error`: Error server

### Error Response Format

Ketika terjadi error validasi:

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "title": [
            "The title field is required."
        ],
        "image_url": [
            "The image url must be a valid URL."
        ]
    }
}
```

---

## Setup React untuk Konsumsi API

### 1. Install Dependencies

```bash
npm install axios
# atau
yarn add axios
```

### 2. Buat API Service Layer

Buat file `src/services/api.js` atau `src/utils/api.js`:

```javascript
import axios from 'axios';

// Konfigurasi base URL
const API_BASE_URL = process.env.REACT_APP_API_URL || 'http://localhost:8000/api';

// Buat instance axios dengan konfigurasi default
const apiClient = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  timeout: 10000, // 10 detik
});

// Request Interceptor (untuk menambahkan token, dll)
apiClient.interceptors.request.use(
  (config) => {
    // Ambil token dari localStorage atau state management
    const token = localStorage.getItem('auth_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// Response Interceptor (untuk handle error global)
apiClient.interceptors.response.use(
  (response) => {
    return response;
  },
  (error) => {
    // Handle error berdasarkan status code
    if (error.response?.status === 401) {
      // Unauthorized - redirect ke login
      localStorage.removeItem('auth_token');
      window.location.href = '/login';
    }
    
    // Return error untuk dihandle di component
    return Promise.reject(error);
  }
);

export default apiClient;
```

### 3. Buat Service Functions untuk Each Resource

Buat file `src/services/principlesService.js`:

```javascript
import apiClient from './api';

export const principlesService = {
  // GET /api/principles
  getAll: async () => {
    const response = await apiClient.get('/principles');
    return response.data; // { success, message, data }
  },

  // GET /api/principles/{id}
  getById: async (id) => {
    const response = await apiClient.get(`/principles/${id}`);
    return response.data;
  },

  // POST /api/principles
  create: async (data) => {
    const response = await apiClient.post('/principles', data);
    return response.data;
  },

  // PUT /api/principles/{id}
  update: async (id, data) => {
    const response = await apiClient.put(`/principles/${id}`, data);
    return response.data;
  },

  // PATCH /api/principles/{id}
  patch: async (id, data) => {
    const response = await apiClient.patch(`/principles/${id}`, data);
    return response.data;
  },

  // DELETE /api/principles/{id}
  delete: async (id) => {
    const response = await apiClient.delete(`/principles/${id}`);
    return response.data;
  },
};
```

Buat file `src/services/teamsService.js`:

```javascript
import apiClient from './api';

export const teamsService = {
  // GET /api/teams
  getAll: async () => {
    const response = await apiClient.get('/teams');
    return response.data; // Array langsung
  },

  // GET /api/teams/active
  getActive: async () => {
    const response = await apiClient.get('/teams/active');
    return response.data;
  },

  // GET /api/teams/{id}
  getById: async (id) => {
    const response = await apiClient.get(`/teams/${id}`);
    return response.data;
  },

  // POST /api/teams
  create: async (data) => {
    const response = await apiClient.post('/teams', data);
    return response.data;
  },

  // PUT /api/teams/{id}
  update: async (id, data) => {
    const response = await apiClient.put(`/teams/${id}`, data);
    return response.data;
  },

  // DELETE /api/teams/{id}
  delete: async (id) => {
    const response = await apiClient.delete(`/teams/${id}`);
    return response.data;
  },
};
```

### 4. Setup Environment Variables

Buat file `.env` di root React project:

```env
REACT_APP_API_URL=http://localhost:8000/api
```

Untuk production:
```env
REACT_APP_API_URL=https://yourdomain.com/api
```

---

## Contoh Implementasi

### 1. Menggunakan React Hooks (useState + useEffect)

```javascript
import React, { useState, useEffect } from 'react';
import { principlesService } from '../services/principlesService';

function PrinciplesList() {
  const [principles, setPrinciples] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    fetchPrinciples();
  }, []);

  const fetchPrinciples = async () => {
    try {
      setLoading(true);
      setError(null);
      const response = await principlesService.getAll();
      
      // Handle response format dari PrincipleController
      if (response.success) {
        setPrinciples(response.data);
      } else {
        setError('Failed to fetch principles');
      }
    } catch (err) {
      setError(err.response?.data?.message || 'Something went wrong');
    } finally {
      setLoading(false);
    }
  };

  if (loading) return <div>Loading...</div>;
  if (error) return <div>Error: {error}</div>;

  return (
    <div>
      <h1>Principles</h1>
      {principles.map((principle) => (
        <div key={principle.id}>
          <h3>{principle.title}</h3>
          <p>{principle.description}</p>
        </div>
      ))}
    </div>
  );
}

export default PrinciplesList;
```

### 2. Menggunakan Custom Hook

Buat file `src/hooks/usePrinciples.js`:

```javascript
import { useState, useEffect } from 'react';
import { principlesService } from '../services/principlesService';

export const usePrinciples = () => {
  const [principles, setPrinciples] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);

  useEffect(() => {
    fetchPrinciples();
  }, []);

  const fetchPrinciples = async () => {
    try {
      setLoading(true);
      setError(null);
      const response = await principlesService.getAll();
      if (response.success) {
        setPrinciples(response.data);
      }
    } catch (err) {
      setError(err.response?.data?.message || 'Failed to fetch');
    } finally {
      setLoading(false);
    }
  };

  const createPrinciple = async (data) => {
    try {
      const response = await principlesService.create(data);
      if (response.success) {
        setPrinciples([...principles, response.data]);
        return { success: true, data: response.data };
      }
    } catch (err) {
      const errorMessage = err.response?.data?.message || 'Failed to create';
      return { success: false, error: errorMessage };
    }
  };

  const updatePrinciple = async (id, data) => {
    try {
      const response = await principlesService.update(id, data);
      if (response.success) {
        setPrinciples(principles.map(p => p.id === id ? response.data : p));
        return { success: true, data: response.data };
      }
    } catch (err) {
      const errorMessage = err.response?.data?.message || 'Failed to update';
      return { success: false, error: errorMessage };
    }
  };

  const deletePrinciple = async (id) => {
    try {
      await principlesService.delete(id);
      setPrinciples(principles.filter(p => p.id !== id));
      return { success: true };
    } catch (err) {
      const errorMessage = err.response?.data?.message || 'Failed to delete';
      return { success: false, error: errorMessage };
    }
  };

  return {
    principles,
    loading,
    error,
    fetchPrinciples,
    createPrinciple,
    updatePrinciple,
    deletePrinciple,
  };
};
```

Gunakan di component:

```javascript
import React from 'react';
import { usePrinciples } from '../hooks/usePrinciples';

function PrinciplesPage() {
  const {
    principles,
    loading,
    error,
    createPrinciple,
    updatePrinciple,
    deletePrinciple,
  } = usePrinciples();

  const handleCreate = async () => {
    const result = await createPrinciple({
      title: 'New Principle',
      image_url: 'https://example.com/image.jpg',
      description: 'Description here',
    });
    
    if (result.success) {
      alert('Created successfully!');
    } else {
      alert(`Error: ${result.error}`);
    }
  };

  if (loading) return <div>Loading...</div>;
  if (error) return <div>Error: {error}</div>;

  return (
    <div>
      <button onClick={handleCreate}>Create New</button>
      {principles.map((principle) => (
        <div key={principle.id}>
          <h3>{principle.title}</h3>
          <button onClick={() => deletePrinciple(principle.id)}>Delete</button>
        </div>
      ))}
    </div>
  );
}
```

### 3. Menggunakan React Query (TanStack Query)

Install:
```bash
npm install @tanstack/react-query
```

Setup QueryClient di `src/App.js`:

```javascript
import { QueryClient, QueryClientProvider } from '@tanstack/react-query';

const queryClient = new QueryClient();

function App() {
  return (
    <QueryClientProvider client={queryClient}>
      {/* Your components */}
    </QueryClientProvider>
  );
}
```

Gunakan di component:

```javascript
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { principlesService } from '../services/principlesService';

function PrinciplesList() {
  const queryClient = useQueryClient();

  // Fetch data
  const { data, isLoading, error } = useQuery({
    queryKey: ['principles'],
    queryFn: async () => {
      const response = await principlesService.getAll();
      return response.success ? response.data : [];
    },
  });

  // Create mutation
  const createMutation = useMutation({
    mutationFn: principlesService.create,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['principles'] });
    },
  });

  // Update mutation
  const updateMutation = useMutation({
    mutationFn: ({ id, data }) => principlesService.update(id, data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['principles'] });
    },
  });

  // Delete mutation
  const deleteMutation = useMutation({
    mutationFn: principlesService.delete,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['principles'] });
    },
  });

  if (isLoading) return <div>Loading...</div>;
  if (error) return <div>Error: {error.message}</div>;

  return (
    <div>
      {data?.map((principle) => (
        <div key={principle.id}>
          <h3>{principle.title}</h3>
          <button onClick={() => deleteMutation.mutate(principle.id)}>
            Delete
          </button>
        </div>
      ))}
    </div>
  );
}
```

### 4. Form dengan Validasi

```javascript
import React, { useState } from 'react';
import { principlesService } from '../services/principlesService';

function PrincipleForm({ onSuccess }) {
  const [formData, setFormData] = useState({
    title: '',
    image_url: '',
    description: '',
    is_active: true,
    sort_order: 0,
  });
  const [errors, setErrors] = useState({});
  const [loading, setLoading] = useState(false);

  const handleChange = (e) => {
    const { name, value, type, checked } = e.target;
    setFormData({
      ...formData,
      [name]: type === 'checkbox' ? checked : value,
    });
    // Clear error ketika user mulai mengetik
    if (errors[name]) {
      setErrors({ ...errors, [name]: null });
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setErrors({});

    try {
      const response = await principlesService.create(formData);
      if (response.success) {
        onSuccess?.(response.data);
        // Reset form
        setFormData({
          title: '',
          image_url: '',
          description: '',
          is_active: true,
          sort_order: 0,
        });
      }
    } catch (err) {
      if (err.response?.status === 422) {
        // Validation errors
        setErrors(err.response.data.errors || {});
      } else {
        setErrors({ general: err.response?.data?.message || 'Something went wrong' });
      }
    } finally {
      setLoading(false);
    }
  };

  return (
    <form onSubmit={handleSubmit}>
      {errors.general && <div className="error">{errors.general}</div>}
      
      <div>
        <label>Title *</label>
        <input
          type="text"
          name="title"
          value={formData.title}
          onChange={handleChange}
          required
        />
        {errors.title && <span className="error">{errors.title[0]}</span>}
      </div>

      <div>
        <label>Image URL *</label>
        <input
          type="url"
          name="image_url"
          value={formData.image_url}
          onChange={handleChange}
          required
        />
        {errors.image_url && <span className="error">{errors.image_url[0]}</span>}
      </div>

      <div>
        <label>Description</label>
        <textarea
          name="description"
          value={formData.description}
          onChange={handleChange}
        />
      </div>

      <div>
        <label>
          <input
            type="checkbox"
            name="is_active"
            checked={formData.is_active}
            onChange={handleChange}
          />
          Active
        </label>
      </div>

      <div>
        <label>Sort Order</label>
        <input
          type="number"
          name="sort_order"
          value={formData.sort_order}
          onChange={handleChange}
          min="0"
        />
      </div>

      <button type="submit" disabled={loading}>
        {loading ? 'Creating...' : 'Create'}
      </button>
    </form>
  );
}

export default PrincipleForm;
```

---

## Error Handling

### 1. Global Error Handler

Tambahkan di `src/services/api.js`:

```javascript
// Response Interceptor dengan error handling lengkap
apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    const { response } = error;

    if (!response) {
      // Network error atau server tidak merespons
      return Promise.reject({
        message: 'Network error. Please check your connection.',
        status: 0,
      });
    }

    const { status, data } = response;

    switch (status) {
      case 400:
        return Promise.reject({
          message: data.message || 'Bad Request',
          errors: data.errors,
          status: 400,
        });
      
      case 401:
        // Unauthorized
        localStorage.removeItem('auth_token');
        window.location.href = '/login';
        return Promise.reject({
          message: 'Unauthorized. Please login again.',
          status: 401,
        });
      
      case 403:
        return Promise.reject({
          message: 'You do not have permission to perform this action.',
          status: 403,
        });
      
      case 404:
        return Promise.reject({
          message: 'Resource not found.',
          status: 404,
        });
      
      case 422:
        // Validation errors
        return Promise.reject({
          message: data.message || 'Validation failed',
          errors: data.errors,
          status: 422,
        });
      
      case 500:
        return Promise.reject({
          message: 'Server error. Please try again later.',
          status: 500,
        });
      
      default:
        return Promise.reject({
          message: data.message || 'An error occurred',
          status: status,
        });
    }
  }
);
```

### 2. Error Boundary Component

Buat `src/components/ErrorBoundary.js`:

```javascript
import React from 'react';

class ErrorBoundary extends React.Component {
  constructor(props) {
    super(props);
    this.state = { hasError: false, error: null };
  }

  static getDerivedStateFromError(error) {
    return { hasError: true, error };
  }

  componentDidCatch(error, errorInfo) {
    console.error('Error caught by boundary:', error, errorInfo);
  }

  render() {
    if (this.state.hasError) {
      return (
        <div>
          <h2>Something went wrong.</h2>
          <p>{this.state.error?.message}</p>
          <button onClick={() => this.setState({ hasError: false, error: null })}>
            Try again
          </button>
        </div>
      );
    }

    return this.props.children;
  }
}

export default ErrorBoundary;
```

---

## Best Practices

### 1. **Gunakan Service Layer**
Pisahkan logika API call ke service layer, jangan langsung panggil axios di component.

### 2. **Consistent Error Handling**
Gunakan interceptor untuk handle error secara global, tapi tetap handle error spesifik di component jika diperlukan.

### 3. **Loading States**
Selalu tampilkan loading state saat fetch data untuk UX yang lebih baik.

### 4. **Optimistic Updates**
Untuk UX yang lebih cepat, update UI sebelum konfirmasi dari server (dengan rollback jika gagal).

### 5. **Caching**
Gunakan React Query atau SWR untuk caching dan mengurangi unnecessary API calls.

### 6. **TypeScript (Optional)**
Pertimbangkan menggunakan TypeScript untuk type safety:

```typescript
interface Principle {
  id: number;
  title: string;
  image_url: string;
  icon_svg?: string;
  description?: string;
  is_active: boolean;
  sort_order: number;
  created_at: string;
  updated_at: string;
}

interface ApiResponse<T> {
  success: boolean;
  message: string;
  data: T;
}
```

### 7. **Environment Variables**
Selalu gunakan environment variables untuk base URL, jangan hardcode.

### 8. **Request Cancellation**
Gunakan AbortController untuk cancel request yang tidak diperlukan lagi:

```javascript
useEffect(() => {
  const controller = new AbortController();
  
  apiClient.get('/principles', { signal: controller.signal })
    .then(response => {
      // Handle response
    })
    .catch(err => {
      if (err.name !== 'CanceledError') {
        // Handle error
      }
    });

  return () => {
    controller.abort();
  };
}, []);
```

---

## Kesimpulan

Dokumentasi ini menjelaskan:

1. ✅ Prinsip kerja API Laravel RESTful
2. ✅ Semua endpoint yang tersedia (Principles & Teams)
3. ✅ Format request dan response
4. ✅ Setup dan konfigurasi untuk React
5. ✅ Contoh implementasi dengan berbagai pendekatan
6. ✅ Error handling yang komprehensif
7. ✅ Best practices untuk production

Untuk pertanyaan lebih lanjut atau bantuan implementasi, silakan hubungi tim backend.

