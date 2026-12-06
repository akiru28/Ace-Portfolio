import CountUp from '../CountUp'

export default function StatCard({ value, label }) {
  const parsedValue = String(value).trim().match(/^([+-]?(?:\d{1,3}(?:,\d{3})*|\d+)(?:\.\d+)?)(.*)$/)
  const numericValue = parsedValue ? Number(parsedValue[1].replace(/,/g, '')) : NaN

  return (
    <div className='rounded-2xl border border-sky-200/80 bg-white/85 p-3.5 shadow-[0_18px_45px_-35px_rgba(53,78,130,.35)] sm:p-5'>
      <span className='block font-display text-xl font-semibold tracking-tight text-slate-900 sm:text-2xl'>
        {Number.isFinite(numericValue) ? (
          <CountUp from={0} to={numericValue} suffix={parsedValue[2]} duration={1.6} />
        ) : value}
      </span>
      <span className='mt-2 block font-mono text-[8px] uppercase tracking-[.13em] text-slate-500 sm:text-[9px]'>{label}</span>
    </div>
  )
}