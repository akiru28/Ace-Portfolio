import axios from 'axios'

const appBase = document.querySelector('meta[name="php-app-base"]')?.content || __PHP_APP_BASE__
const normalizedAppBase = `${appBase.replace(/\/+$/, '')}/`
const API_BASE = import.meta.env.VITE_API_BASE_URL || (import.meta.env.DEV ? '/api' : `${normalizedAppBase}api`)
const ASSET_BASE = import.meta.env.VITE_ASSET_BASE_URL || (import.meta.env.DEV ? '/portfolio-assets/' : normalizedAppBase)

const instance = axios.create()

export function getAssetUrl(path) {
  if (!path) return ''
  if (/^(https?:)?\/\//i.test(path) || path.startsWith('data:')) return path
  const normalizedPath = path.replace(/^\/+/, '')
  const base = normalizedPath.startsWith('admin/') ? normalizedAppBase : ASSET_BASE
  return `${base.replace(/\/?$/, '/')}${normalizedPath}`
}

export function getAppPageUrl(path) {
  const normalizedPath = path.replace(/^\/+/, '')
  const base = import.meta.env.DEV ? `http://localhost${__PHP_APP_BASE__}` : normalizedAppBase

  return `${base.replace(/\/?$/, '/')}${normalizedPath}`
}

export const apiService = {
  getPersonalInfo: () => instance.get(API_BASE + '/get_personal_info.php'),
  getSkills: () => instance.get(API_BASE + '/get_skills.php'),
  getProjects: () => instance.get(API_BASE + '/get_projects.php'),
  getActivities: () => instance.get(API_BASE + '/get_activities.php'),
  getCertificates: () => instance.get(API_BASE + '/get_certificates.php'),
  getAchievements: () => instance.get(API_BASE + '/get_achievements.php'),
  getExperience: () => instance.get(API_BASE + '/get_experience.php'),
  postContact: (data) => instance.post(API_BASE + '/contact.php', data),
  getComments: () => instance.get(API_BASE + '/get_comments.php'),
  postComment: (formData) => instance.post(API_BASE + '/post_comment.php', formData),
}

export default apiService
