import { useEffect, useState } from 'react'
import { ArrowUpRight, ImagePlus, Mail, MapPin, MessageCircle, Phone, Send, UserRound } from 'lucide-react'
import api, { getAssetUrl } from '../../api'

const EMPTY_COMMENT = { name: '', message: '', avatar: null }

export default function Contact({ onReady }) {
  const [contactData, setContactData] = useState(null)
  const [comments, setComments] = useState([])
  const [newComment, setNewComment] = useState(EMPTY_COMMENT)
  const [avatarPreview, setAvatarPreview] = useState('')
  const [contactDataError, setContactDataError] = useState('')
  const [commentSubmitting, setCommentSubmitting] = useState(false)
  const [contactSubmitting, setContactSubmitting] = useState(false)
  const [contactStatus, setContactStatus] = useState(null)
  const [commentStatus, setCommentStatus] = useState(null)
  const [commentsError, setCommentsError] = useState('')

  useEffect(() => {
    let active = true

    Promise.allSettled([api.getPersonalInfo(), api.getComments()])
      .then(([contactResult, commentsResult]) => {
        if (!active) return

        if (contactResult.status === 'fulfilled') {
          setContactData(contactResult.value.data?.data || null)
        } else {
          console.error('Failed to load contact details', contactResult.reason)
          setContactDataError('Contact details are temporarily unavailable.')
        }

        if (commentsResult.status === 'fulfilled') {
          const entries = commentsResult.value.data?.data
          if (Array.isArray(entries)) {
            setComments(entries)
          } else {
            console.error('Failed to load comments', new Error('Comments API returned an invalid response.'))
            setCommentsError('Comments are temporarily unavailable.')
          }
        } else {
          console.error('Failed to load comments', commentsResult.reason)
          setCommentsError('Comments are temporarily unavailable.')
        }
      })
      .finally(() => {
        if (!active) return
        onReady?.('contact')
      })

    return () => {
      active = false
    }
  }, [onReady])

  useEffect(() => {
    if (!newComment.avatar) {
      setAvatarPreview('')
      return undefined
    }

    const objectUrl = URL.createObjectURL(newComment.avatar)
    setAvatarPreview(objectUrl)
    return () => URL.revokeObjectURL(objectUrl)
  }, [newComment.avatar])

  async function handleContactSubmit(event) {
    event.preventDefault()
    setContactSubmitting(true)
    setContactStatus(null)
    const form = event.currentTarget
    const formData = Object.fromEntries(new FormData(form))

    try {
      const res = await api.postContact(formData)
      setContactStatus({
        type: res.data?.data?.emailSent === false ? 'error' : 'success',
        text: res.data?.message || 'Your message was submitted.',
      })
      form.reset()
    } catch (error) {
      setContactStatus({ type: 'error', text: error.response?.data?.error || 'Unable to send your message. Please try again.' })
    } finally {
      setContactSubmitting(false)
    }
  }

  async function handleCommentSubmit(event) {
    event.preventDefault()
    setCommentSubmitting(true)
    setCommentStatus(null)
    const formData = new FormData()
    formData.append('name', newComment.name.trim())
    formData.append('message', newComment.message.trim())
    if (newComment.avatar) formData.append('avatar', newComment.avatar)

    try {
      const res = await api.postComment(formData)
      const postedComment = res.data?.data
      if (!postedComment || typeof postedComment.id === 'undefined') {
        throw new Error('Comments API returned an invalid response.')
      }
      if (postedComment.is_approved === true) {
        setComments((current) => [postedComment, ...current])
      }
      setNewComment(EMPTY_COMMENT)
      setCommentStatus({ type: 'success', text: res.data?.message || 'Comment posted.' })
    } catch (error) {
      console.error('Failed to post comment', error)
      setCommentStatus({ type: 'error', text: error.response?.data?.error || 'Unable to post your comment. Please try again.' })
    } finally {
      setCommentSubmitting(false)
    }
  }

  return (
    <section id='contact' className='section-shell relative overflow-hidden py-24 sm:py-32'>
      <div className='pointer-events-none absolute -right-36 top-0 h-[34rem] w-[34rem] rounded-full bg-sky-300/20 blur-[120px]' />
      <div className='relative mx-auto max-w-6xl px-5 sm:px-8'>
        <div className='mb-12 max-w-2xl'>
          <p className='section-kicker'>03 / Contact</p>
          <h2 className='section-title'>Let's build something<br /><span className='text-slate-500'>worth remembering.</span></h2>
          <p className='mt-5 max-w-lg text-sm leading-7 text-slate-600'>Have a project, question, or just want to say hello? Send a note or leave a message on the wall.</p>
        </div>

        <div className='grid gap-5 lg:grid-cols-[.9fr_1.1fr]'>
          <div className='rounded-2xl border border-sky-200/80 bg-white/85 p-5 shadow-[0_18px_45px_-35px_rgba(53,78,130,.35)] sm:p-7'>
            <div className='mb-6 flex items-center gap-3'>
              <span className='icon-badge icon-badge--sky flex h-10 w-10 items-center justify-center rounded-xl border border-sky-200 bg-sky-50 text-sky-700'><Mail className='h-4 w-4' /></span>
              <div>
                <h3 className='font-display text-base font-semibold text-slate-900'>Send a message</h3>
                <p className='mt-1 text-xs text-slate-500'>I usually reply as soon as I can.</p>
              </div>
            </div>

            <form onSubmit={handleContactSubmit} className='space-y-4'>
              <div className='grid gap-4 sm:grid-cols-2'>
                <Field label='Name'>
                  <input name='name' type='text' autoComplete='name' placeholder='Your name' required minLength={2} maxLength={100} className='form-input' />
                </Field>
                <Field label='Email'>
                  <input name='email' type='email' autoComplete='email' placeholder='you@example.com' required maxLength={150} className='form-input' />
                </Field>
              </div>
              <Field label='Message'>
                <textarea name='message' rows={5} placeholder='Tell me a little about it...' required minLength={10} maxLength={5000} className='form-input resize-y' />
              </Field>
              <button type='submit' disabled={contactSubmitting} className='inline-flex w-full items-center justify-center gap-2 rounded-xl bg-violet-600 px-5 py-3 text-xs font-semibold text-white transition hover:bg-violet-700 disabled:cursor-wait disabled:opacity-60'>
                {contactSubmitting ? 'Sending...' : 'Send message'} <Send className='h-3.5 w-3.5' />
              </button>
              {contactStatus && <StatusMessage status={contactStatus} />}
            </form>

            <div className='mt-7 space-y-3 border-t border-slate-200 pt-5'>
              {contactData?.email && <ContactDetail icon={Mail} label='Email' value={contactData.email} href={`mailto:${contactData.email}`} />}
              {contactData?.phone && <ContactDetail icon={Phone} label='Phone' value={contactData.phone} href={`tel:${contactData.phone}`} />}
              {contactData?.location && <ContactDetail icon={MapPin} label='Location' value={contactData.location} />}
              {contactDataError && <p role='alert' className='text-xs text-rose-700'>{contactDataError}</p>}
            </div>
          </div>

          <div className='flex min-h-[620px] flex-col rounded-2xl border border-sky-200/80 bg-white/85 p-5 shadow-[0_18px_45px_-35px_rgba(53,78,130,.35)] sm:p-7'>
            <div className='mb-6 flex items-center gap-3'>
              <span className='icon-badge flex h-10 w-10 items-center justify-center rounded-xl border border-violet-200 bg-violet-50 text-violet-700'><MessageCircle className='h-4 w-4' /></span>
              <div>
                <h3 className='font-display text-base font-semibold text-slate-900'>Guestbook</h3>
                <p className='mt-1 text-xs text-slate-500'>Leave a kind word for the wall.</p>
              </div>
            </div>

            <form onSubmit={handleCommentSubmit} className='space-y-4 border-b border-slate-200 pb-6'>
              <div className='grid gap-4 sm:grid-cols-[1fr_auto] sm:items-end'>
                <Field label='Name'>
                  <input value={newComment.name} onChange={(event) => setNewComment((current) => ({ ...current, name: event.target.value }))} placeholder='Your name' required minLength={2} maxLength={80} className='form-input' />
                </Field>
                <label className='flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-sky-200 bg-white px-4 py-3 text-xs text-slate-700 transition hover:border-violet-300 hover:text-violet-700'>
                  {avatarPreview ? <img src={avatarPreview} alt='Avatar preview' className='h-5 w-5 rounded-full object-cover' /> : <ImagePlus className='h-4 w-4' />}
                  {avatarPreview ? 'Change photo' : 'Add avatar'}
                  <input
                    type='file'
                    accept='image/jpeg,image/png,image/gif,image/webp'
                    className='sr-only'
                    onChange={(event) => {
                      const file = event.target.files?.[0] || null
                      if (file && file.size > 2 * 1024 * 1024) {
                        setCommentStatus({ type: 'error', text: 'Avatar image must be 2 MB or smaller.' })
                        event.target.value = ''
                        return
                      }
                      setNewComment((current) => ({ ...current, avatar: file }))
                    }}
                  />
                </label>
              </div>
              <Field label='Message'>
                <textarea value={newComment.message} onChange={(event) => setNewComment((current) => ({ ...current, message: event.target.value }))} rows={3} placeholder='Write a message...' required minLength={3} maxLength={1000} className='form-input resize-y' />
              </Field>
              <div className='flex flex-wrap items-center justify-between gap-3'>
                <p className='text-[10px] text-slate-600'>Keep it kind. Images up to 2 MB. Messages appear after approval.</p>
                <button type='submit' disabled={commentSubmitting} className='inline-flex items-center gap-2 rounded-xl border border-violet-200 bg-white px-4 py-2.5 text-xs text-violet-700 transition hover:border-violet-300 hover:bg-violet-50 disabled:cursor-wait disabled:opacity-60'>
                  {commentSubmitting ? 'Posting...' : 'Post message'} <ArrowUpRight className='h-3.5 w-3.5' />
                </button>
              </div>
              {commentStatus && <StatusMessage status={commentStatus} />}
            </form>

            <div className='mt-5 min-h-0 flex-1'>
              <div className='mb-3 flex items-center justify-between'>
                <h4 className='font-mono text-[10px] uppercase tracking-[.16em] text-slate-500'>Recent messages</h4>
                <span className='font-mono text-[10px] text-slate-600'>{String(comments.length).padStart(2, '0')}</span>
              </div>
              <div className='max-h-[320px] space-y-3 overflow-y-auto pr-1' aria-live='polite'>
                {commentsError ? (
                  <p role='alert' className='py-8 text-center text-xs text-rose-700'>{commentsError}</p>
                ) : comments.length ? (
                  comments.map((comment) => <Comment key={comment.id} comment={comment} />)
                ) : (
                  <p className='py-8 text-center text-xs text-slate-500'>No messages yet. Start the conversation.</p>
                )}
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}

function Field({ label, children }) {
  return (
    <label className='block space-y-2'>
      <span className='font-mono text-[10px] uppercase tracking-wider text-slate-500'>{label}</span>
      {children}
    </label>
  )
}

function StatusMessage({ status }) {
  return <p role={status.type === 'error' ? 'alert' : 'status'} className={`text-xs ${status.type === 'error' ? 'text-rose-700' : 'text-emerald-700'}`}>{status.text}</p>
}

function ContactDetail({ icon: Icon, label, value, href }) {
  const contents = (
    <>
      <span className='icon-badge icon-badge--sky flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-sky-200 bg-sky-50 text-sky-700'><Icon className='h-4 w-4' /></span>
      <span className='w-14 font-mono text-[9px] uppercase tracking-wider text-slate-600'>{label}</span>
      <span className='min-w-0 truncate text-xs text-slate-700'>{value}</span>
    </>
  )
  return href ? <a href={href} className='flex items-center gap-3 transition hover:text-violet-700'>{contents}</a> : <div className='flex items-center gap-3'>{contents}</div>
}

function Comment({ comment }) {
  return (
    <article className='rounded-xl border border-sky-100 bg-sky-50/70 p-4 dark:border-white/10 dark:bg-slate-900/80'>
      <div className='flex items-start gap-3'>
        {comment.avatar ? (
          <img src={getAssetUrl(comment.avatar)} alt='' className='h-9 w-9 shrink-0 rounded-full object-cover' loading='lazy' />
        ) : (
          <span className='flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-violet-200 bg-white text-xs font-medium text-violet-700'><UserRound className='h-4 w-4' /></span>
        )}
        <div className='min-w-0 flex-1'>
          <div className='flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1'>
            <h5 className='truncate text-xs font-medium text-slate-800'>{comment.name}</h5>
            {comment.created_at && <time className='text-[10px] text-slate-600'>{new Date(comment.created_at).toLocaleDateString()}</time>}
          </div>
          <p className='mt-2 whitespace-pre-wrap break-words text-xs leading-5 text-slate-600'>{comment.message}</p>
        </div>
      </div>
    </article>
  )
}
