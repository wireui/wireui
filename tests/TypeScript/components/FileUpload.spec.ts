import FileUpload from '@/components/FileUpload'

const file = (name: string, type: string) => new File(['x'], name, { type })

const mountUpload = ({ accept = '', multiple = false, disabled = false } = {}) => {
  const upload = new FileUpload()
  const input = document.createElement('input')
  const root = document.createElement('div')
  const child = root.appendChild(document.createElement('span'))
  const changed = jest.fn()

  Object.assign(input, { type: 'file', accept, multiple, disabled })
  Object.defineProperty(input, 'files', { writable: true, value: [] })
  input.addEventListener('change', changed)

  window.DataTransfer = class {
    files: File[] = []
    items = { add: (item: File) => this.files.push(item) }
  } as any

  upload.$root = root
  upload.$refs = { input }
  upload.$props = { model: 'photos' }
  upload.$wire = { $removeUpload: jest.fn() } as any

  return {
    upload,
    input,
    child,
    changed,
    drop: (...files: File[]) => upload.drop({ dataTransfer: { files } } as any)
  }
}

const photo = file('photo.JPG', 'image/jpeg')
const pdf = file('notes.pdf', 'application/pdf')

describe('Testing the file upload component', () => {
  it('should send only the first file when it is not multiple', () => {
    const { input, changed, drop } = mountUpload()

    drop(photo, pdf)

    expect(input.files).toEqual([photo])
    expect(changed).toHaveBeenCalledTimes(1)
  })

  it('should send every file when it is multiple', () => {
    const { input, drop } = mountUpload({ multiple: true })

    drop(photo, pdf)

    expect(input.files).toEqual([photo, pdf])
  })

  it.each([
    ['image/*', [photo]],
    ['image/jpeg', [photo]],
    ['.jpg, .png', [photo]],
    ['.pdf,image/*', [photo, pdf]],
    ['', [photo, pdf]]
  ])('should keep only the files that match the accept "%s"', (accept, expected) => {
    const { input, drop } = mountUpload({ accept, multiple: true })

    drop(photo, pdf)

    expect(input.files).toEqual(expected)
  })

  it('should not upload when nothing matches', () => {
    const { changed, drop } = mountUpload({ accept: '.zip' })

    drop(photo)

    expect(changed).not.toHaveBeenCalled()
  })

  it('should not upload to a disabled field', () => {
    const { changed, drop } = mountUpload({ disabled: true })

    drop(photo)

    expect(changed).not.toHaveBeenCalled()
  })

  it('should stop highlighting only when the pointer leaves the field', () => {
    const { upload, child } = mountUpload()

    upload.isDragging = true
    upload.leave({ relatedTarget: child } as any)
    expect(upload.isDragging).toBeTrue()

    upload.leave({ relatedTarget: document.body } as any)
    expect(upload.isDragging).toBeFalse()
  })

  it('should follow the progress of the upload', () => {
    const { upload } = mountUpload()

    upload.start()
    expect(upload.isUploading).toBeTrue()
    expect(upload.progress).toBe(0)

    upload.advance({ detail: { progress: 42 } } as any)
    expect(upload.progress).toBe(42)

    upload.finish()
    expect(upload.isUploading).toBeFalse()
  })

  it('should remove an uploaded file', () => {
    const { upload } = mountUpload()

    upload.remove('tmp-name.jpg')

    expect(upload.$wire.$removeUpload).toHaveBeenCalledWith('photos', 'tmp-name.jpg')
  })
})
